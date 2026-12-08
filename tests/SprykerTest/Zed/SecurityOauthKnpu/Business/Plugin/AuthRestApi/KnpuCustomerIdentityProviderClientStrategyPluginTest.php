<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\AuthRestApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\AuthRestApi\KnpuCustomerIdentityProviderClientStrategyPlugin;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Plugin
 * @group AuthRestApi
 * @group KnpuCustomerIdentityProviderClientStrategyPluginTest
 * Add your own group annotations below this line
 */
class KnpuCustomerIdentityProviderClientStrategyPluginTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_api_keycloak';

    protected const string WEB_REDIRECT_URI = 'https://shop.example.com/auth/callback';

    protected const string APP_REDIRECT_URI = 'com.example.shop:/oauth2redirect';

    protected const string CODE = 'identity-provider-code';

    protected const string CODE_VERIFIER = 'dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk';

    protected const string EXTERNAL_ID = 'keycloak-user-1';

    protected const string EMAIL = 'sonia.wagner@example.com';

    protected SecurityOauthKnpuBusinessTester $tester;

    /**
     * @var \ArrayObject<int, array<string, mixed>>
     */
    protected ArrayObject $identityProviderRequests;

    protected function _before(): void
    {
        parent::_before();

        $this->identityProviderRequests = new ArrayObject();

        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => []);
        $this->tester->mockConfigMethod('getStorefrontApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER)
                ->setStatePrefix('kc')
                ->setRedirectUris([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI]),
        ]);
    }

    public function testGivenAnEnabledProviderWithAKnpuClientWhenCheckingApplicabilityThenThePluginIsApplicable(): void
    {
        // Arrange
        $this->setIdentityProvider([]);

        // Act
        $isApplicable = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->isApplicable(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($isApplicable);
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function unavailableIdentityProviderDataProvider(): array
    {
        return [
            'Back Office provider' => ['sso_zed', ['sso_zed']],
            'enabled provider without a KnpU client' => [static::IDENTITY_PROVIDER, []],
        ];
    }

    /**
     * @dataProvider unavailableIdentityProviderDataProvider
     *
     * @param list<string> $enabledClientKeys
     */
    public function testGivenAnUnavailableIdentityProviderWhenCheckingApplicabilityThenThePluginIsNotApplicable(
        string $identityProvider,
        array $enabledClientKeys
    ): void {
        // Arrange
        $this->setIdentityProvider([], $enabledClientKeys);

        // Act
        $isApplicable = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->isApplicable(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI)->setProvider($identityProvider),
        );

        // Assert
        $this->assertFalse($isApplicable);
    }

    public function testGivenAValidCodeWhenGettingTheResourceOwnerThenTheResourceOwnerOfTheClientIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
            'given_name' => 'Sonia',
            'family_name' => 'Wagner',
        ]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::APP_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($resourceOwnerResponseTransfer->getIsSuccessful());
        $resourceOwnerTransfer = $resourceOwnerResponseTransfer->getResourceOwnerOrFail();
        $this->assertSame(static::IDENTITY_PROVIDER, $resourceOwnerTransfer->getProvider());
        $this->assertSame(static::EXTERNAL_ID, $resourceOwnerTransfer->getId());
        $this->assertSame(static::EMAIL, $resourceOwnerTransfer->getEmail());
        $this->assertSame('Sonia', $resourceOwnerTransfer->getFirstName());
        $this->assertSame('Wagner', $resourceOwnerTransfer->getLastName());
    }

    public function testGivenAValidCodeWhenGettingTheResourceOwnerThenTheVerifierAndRedirectUriAreSentToTheIdentityProvider(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
        ]));

        // Act
        $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner($this->createRequestTransfer(static::APP_REDIRECT_URI));

        // Assert
        parse_str((string)$this->identityProviderRequests[0]['request']->getBody(), $tokenRequestParameters);
        $this->assertSame('authorization_code', $tokenRequestParameters['grant_type']);
        $this->assertSame(static::CODE, $tokenRequestParameters['code']);
        $this->assertSame(static::CODE_VERIFIER, $tokenRequestParameters['code_verifier']);
        $this->assertSame(static::APP_REDIRECT_URI, $tokenRequestParameters['redirect_uri']);
    }

    public function testGivenAProviderThatIsNotEnabledForTheStorefrontApiWhenGettingTheResourceOwnerThenNoCodeIsExchanged(): void
    {
        // Arrange
        $this->setIdentityProvider([], ['sso_zed']);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI)->setProvider('sso_zed'),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertCount(0, $this->identityProviderRequests);
    }

    public function testGivenAProviderWithoutKnpuClientWhenGettingTheResourceOwnerThenNoCodeIsExchanged(): void
    {
        // Arrange
        $this->setIdentityProvider([], []);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertCount(0, $this->identityProviderRequests);
    }

    public function testGivenTheIdentityProviderRejectsTheCodeWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new Response(400, ['Content-Type' => 'application/json'], (string)json_encode(['error' => 'invalid_grant'])),
        ]);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
    }

    public function testGivenTheIdentityProviderIsUnreachableWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new ConnectException('Connection refused', new Request('POST', 'https://idp.example.com/token')),
        ]);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
    }

    /**
     * Without the guard the id becomes an empty string and passes the null checks of the identity strategy:
     * every later sign-in without an id would then resolve to the same customer.
     */
    public function testGivenAResourceOwnerWithoutIdWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses(['sub' => null, 'email' => static::EMAIL]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
    }

    public function testGivenATokenResponseWithoutAccessTokenWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
        ]);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
    }

    public function testGivenAnEmailTheIdentityProviderMarksNotVerifiedWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
            'email_verified' => false,
        ]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuCustomerIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
    }

    /**
     * @param array<\Psr\Http\Message\ResponseInterface|\Throwable> $identityProviderResponses
     * @param list<string> $enabledClientKeys
     */
    protected function setIdentityProvider(array $identityProviderResponses, array $enabledClientKeys = [self::IDENTITY_PROVIDER]): void
    {
        $this->tester->mockFactoryMethod(
            'getOauthClientRegistry',
            $this->tester->createIdentityProviderClientRegistry($identityProviderResponses, $this->identityProviderRequests, $enabledClientKeys),
        );
    }

    protected function createKnpuCustomerIdentityProviderClientStrategyPlugin(): KnpuCustomerIdentityProviderClientStrategyPlugin
    {
        $knpuCustomerIdentityProviderClientStrategyPlugin = new KnpuCustomerIdentityProviderClientStrategyPlugin();
        $knpuCustomerIdentityProviderClientStrategyPlugin->setBusinessFactory($this->tester->getFactory());

        return $knpuCustomerIdentityProviderClientStrategyPlugin;
    }

    protected function createRequestTransfer(string $redirectUri): ResourceOwnerRequestTransfer
    {
        return (new ResourceOwnerRequestTransfer())
            ->setProvider(static::IDENTITY_PROVIDER)
            ->setCode(static::CODE)
            ->setCodeVerifier(static::CODE_VERIFIER)
            ->setRedirectUri($redirectUri);
    }
}
