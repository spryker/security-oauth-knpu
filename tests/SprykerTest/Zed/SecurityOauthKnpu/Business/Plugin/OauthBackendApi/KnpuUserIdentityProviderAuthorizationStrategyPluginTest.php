<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\OauthBackendApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi\KnpuUserIdentityProviderAuthorizationStrategyPlugin;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Plugin
 * @group OauthBackendApi
 * @group KnpuUserIdentityProviderAuthorizationStrategyPluginTest
 * Add your own group annotations below this line
 */
class KnpuUserIdentityProviderAuthorizationStrategyPluginTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_backend_api_keycloak';

    protected const string IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT = 'sso_backend_api_entra';

    protected const string STATE_PREFIX = 'kcb';

    protected const string WEB_REDIRECT_URI = 'https://admin-tool.example.com/auth/callback';

    protected const string APP_REDIRECT_URI = 'com.example.admin:/oauth2redirect';

    protected const string CODE_CHALLENGE = 'E9Melhoa2OwvFrEMTJguCHaoeK1t8URWbuGJSstw-cM';

    /**
     * @uses \SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester::createIdentityProviderClientRegistry()
     */
    protected const string IDENTITY_PROVIDER_CLIENT_ID = 'storefront-api-client';

    protected const string IDENTITY_PROVIDER_AUTHORIZATION_URL = 'https://idp.example.com/auth';

    protected const array SCOPES = ['openid', 'email', 'profile'];

    protected SecurityOauthKnpuBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->mockConfigMethod('getGlobalStorefrontApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())->setClientName('sso_api_keycloak'),
        ]);
        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER)
                ->setStatePrefix(static::STATE_PREFIX)
                ->setScopes(static::SCOPES)
                ->setRedirectUris([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI]),
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setStatePrefix(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setRedirectUris([static::WEB_REDIRECT_URI]),
        ]);

        $this->tester->mockFactoryMethod(
            'getOauthClientRegistry',
            $this->tester->createIdentityProviderClientRegistry([], new ArrayObject(), [static::IDENTITY_PROVIDER, 'sso_api_keycloak']),
        );
    }

    public function testGivenAnEnabledProviderWithAKnpuClientWhenCheckingApplicabilityThenThePluginIsApplicable(): void
    {
        // Act
        $isApplicable = $this->createKnpuUserIdentityProviderAuthorizationStrategyPlugin()->isApplicable(
            $this->createRequestTransfer(static::IDENTITY_PROVIDER, static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($isApplicable);
    }

    /**
     * @dataProvider unavailableIdentityProviderDataProvider
     */
    public function testGivenAnUnavailableIdentityProviderWhenCheckingApplicabilityThenThePluginIsNotApplicable(string $identityProvider): void
    {
        // Act
        $isApplicable = $this->createKnpuUserIdentityProviderAuthorizationStrategyPlugin()->isApplicable(
            $this->createRequestTransfer($identityProvider, static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($isApplicable);
    }

    public function testGivenAnEnabledProviderWhenCreatingTheRequestThenTheUrlCarriesThePkceAndRedirectParameters(): void
    {
        // Act
        $identityProviderAuthorizationResponseTransfer = $this->createKnpuUserIdentityProviderAuthorizationStrategyPlugin()->createAuthorizationRequest(
            $this->createRequestTransfer(static::IDENTITY_PROVIDER, static::APP_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($identityProviderAuthorizationResponseTransfer->getIsSuccessful());
        $this->assertStringStartsWith(static::IDENTITY_PROVIDER_AUTHORIZATION_URL . '?', (string)$identityProviderAuthorizationResponseTransfer->getAuthorizationUrl());

        parse_str((string)parse_url((string)$identityProviderAuthorizationResponseTransfer->getAuthorizationUrl(), PHP_URL_QUERY), $queryParameters);
        $this->assertSame('code', $queryParameters['response_type']);
        $this->assertSame(static::IDENTITY_PROVIDER_CLIENT_ID, $queryParameters['client_id']);
        $this->assertSame(static::APP_REDIRECT_URI, $queryParameters['redirect_uri']);
        $this->assertSame(implode(' ', static::SCOPES), $queryParameters['scope']);
        $this->assertSame(static::CODE_CHALLENGE, $queryParameters['code_challenge']);
        $this->assertSame('S256', $queryParameters['code_challenge_method']);
        $this->assertSame($identityProviderAuthorizationResponseTransfer->getState(), $queryParameters['state']);
    }

    public function testGivenTwoRequestsWhenCreatingThemThenEachStateIsNewAndPrefixed(): void
    {
        // Arrange
        $knpuUserIdentityProviderAuthorizationStrategyPlugin = $this->createKnpuUserIdentityProviderAuthorizationStrategyPlugin();
        $identityProviderAuthorizationRequestTransfer = $this->createRequestTransfer(static::IDENTITY_PROVIDER, static::WEB_REDIRECT_URI);

        // Act
        $firstState = $knpuUserIdentityProviderAuthorizationStrategyPlugin->createAuthorizationRequest($identityProviderAuthorizationRequestTransfer)->getState();
        $secondState = $knpuUserIdentityProviderAuthorizationStrategyPlugin->createAuthorizationRequest($identityProviderAuthorizationRequestTransfer)->getState();

        // Assert
        $this->assertMatchesRegularExpression(sprintf('/^%s_[0-9a-f]{32}$/', static::STATE_PREFIX), (string)$firstState);
        $this->assertMatchesRegularExpression(sprintf('/^%s_[0-9a-f]{32}$/', static::STATE_PREFIX), (string)$secondState);
        $this->assertNotSame($firstState, $secondState);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unavailableIdentityProviderDataProvider(): array
    {
        return [
            'Back Office provider' => ['sso_zed'],
            'Storefront API provider' => ['sso_api_keycloak'],
            'enabled provider without a KnpU client' => [static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT],
        ];
    }

    /**
     * @dataProvider unavailableIdentityProviderDataProvider
     */
    public function testGivenAnUnavailableIdentityProviderWhenCreatingTheRequestThenNoUrlIsBuilt(string $identityProvider): void
    {
        // Act
        $identityProviderAuthorizationResponseTransfer = $this->createKnpuUserIdentityProviderAuthorizationStrategyPlugin()->createAuthorizationRequest(
            $this->createRequestTransfer($identityProvider, static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($identityProviderAuthorizationResponseTransfer->getIsSuccessful());
        $this->assertNull($identityProviderAuthorizationResponseTransfer->getAuthorizationUrl());
    }

    protected function createKnpuUserIdentityProviderAuthorizationStrategyPlugin(): KnpuUserIdentityProviderAuthorizationStrategyPlugin
    {
        $knpuUserIdentityProviderAuthorizationStrategyPlugin = new KnpuUserIdentityProviderAuthorizationStrategyPlugin();
        $knpuUserIdentityProviderAuthorizationStrategyPlugin->setBusinessFactory($this->tester->getFactory());

        return $knpuUserIdentityProviderAuthorizationStrategyPlugin;
    }

    protected function createRequestTransfer(string $identityProvider, string $redirectUri): IdentityProviderAuthorizationRequestTransfer
    {
        return (new IdentityProviderAuthorizationRequestTransfer())
            ->setIdentityProvider($identityProvider)
            ->setRedirectUri($redirectUri)
            ->setCodeChallenge(static::CODE_CHALLENGE);
    }
}
