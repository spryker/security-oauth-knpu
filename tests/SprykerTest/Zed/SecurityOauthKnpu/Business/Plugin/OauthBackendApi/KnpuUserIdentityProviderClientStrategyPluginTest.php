<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\OauthBackendApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Monolog\Handler\TestHandler;
use Monolog\Logger as MonologLogger;
use Monolog\LogRecord;
use Spryker\Shared\Log\LoggerFactory;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi\KnpuUserIdentityProviderClientStrategyPlugin;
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
 * @group KnpuUserIdentityProviderClientStrategyPluginTest
 * Add your own group annotations below this line
 */
class KnpuUserIdentityProviderClientStrategyPluginTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_backend_api_keycloak';

    protected const string WEB_REDIRECT_URI = 'https://admin-tool.example.com/auth/callback';

    protected const string APP_REDIRECT_URI = 'com.example.admin:/oauth2redirect';

    protected const string CODE = 'identity-provider-code';

    protected const string CODE_VERIFIER = 'dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk';

    protected const string EXTERNAL_ID = 'keycloak-user-1';

    protected const string EMAIL = 'harald.schmidt@example.com';

    protected const string LOG_CONTEXT_EXCEPTION = 'exception';

    protected SecurityOauthKnpuBusinessTester $tester;

    /**
     * @var \ArrayObject<int, array<string, mixed>>
     */
    protected ArrayObject $identityProviderRequests;

    protected ?MonologLogger $recordingLogger = null;

    /**
     * @var list<\Monolog\Handler\HandlerInterface>
     */
    protected array $recordingLoggerHandlers = [];

    protected function _before(): void
    {
        parent::_before();

        $this->identityProviderRequests = new ArrayObject();

        $this->tester->mockConfigMethod('getGlobalStorefrontApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())->setClientName('sso_api_keycloak'),
        ]);
        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER)
                ->setStatePrefix('kcb')
                ->setRedirectUris([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI]),
        ]);
    }

    public function testGivenAnEnabledProviderWithAKnpuClientWhenCheckingApplicabilityThenThePluginIsApplicable(): void
    {
        // Arrange
        $this->setIdentityProvider([]);

        // Act
        $isApplicable = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->isApplicable(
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
            'Storefront API provider' => ['sso_api_keycloak', ['sso_api_keycloak']],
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
        $isApplicable = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->isApplicable(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI)->setProvider($identityProvider),
        );

        // Assert
        $this->assertFalse($isApplicable);
    }

    /**
     * @dataProvider unavailableIdentityProviderDataProvider
     *
     * @param list<string> $enabledClientKeys
     */
    public function testGivenAnUnavailableIdentityProviderWhenGettingTheResourceOwnerThenNoCodeIsExchanged(
        string $identityProvider,
        array $enabledClientKeys
    ): void {
        // Arrange
        $this->setIdentityProvider([], $enabledClientKeys);

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI)->setProvider($identityProvider),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertCount(0, $this->identityProviderRequests);
    }

    public function testGivenAValidCodeWhenGettingTheResourceOwnerThenTheResourceOwnerOfTheClientIsReturned(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
            'given_name' => 'Harald',
            'family_name' => 'Schmidt',
        ]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::APP_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($resourceOwnerResponseTransfer->getIsSuccessful());
        $resourceOwnerTransfer = $resourceOwnerResponseTransfer->getResourceOwnerOrFail();
        $this->assertSame(static::IDENTITY_PROVIDER, $resourceOwnerTransfer->getProvider());
        $this->assertSame(static::EXTERNAL_ID, $resourceOwnerTransfer->getId());
        $this->assertSame(static::EMAIL, $resourceOwnerTransfer->getEmail());
        $this->assertSame('Harald', $resourceOwnerTransfer->getFirstName());
        $this->assertSame('Schmidt', $resourceOwnerTransfer->getLastName());
    }

    public function testGivenAValidCodeWhenGettingTheResourceOwnerThenTheVerifierAndRedirectUriAreSentToTheIdentityProvider(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
        ]));

        // Act
        $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner($this->createRequestTransfer(static::APP_REDIRECT_URI));

        // Assert
        parse_str((string)$this->identityProviderRequests[0]['request']->getBody(), $tokenRequestParameters);
        $this->assertSame('authorization_code', $tokenRequestParameters['grant_type']);
        $this->assertSame(static::CODE, $tokenRequestParameters['code']);
        $this->assertSame(static::CODE_VERIFIER, $tokenRequestParameters['code_verifier']);
        $this->assertSame(static::APP_REDIRECT_URI, $tokenRequestParameters['redirect_uri']);
    }

    /**
     * `preferred_username` is a claim the user can often edit, so it must never select the account.
     */
    public function testGivenAResourceOwnerWithOnlyAPreferredUsernameWhenGettingTheResourceOwnerThenItHasNoEmail(): void
    {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'preferred_username' => static::EMAIL,
        ]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwnerOrFail()->getEmail());
    }

    public function testGivenTheIdentityProviderRejectsTheCodeWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturnedAndAWarningNamesTheProvider(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new Response(400, ['Content-Type' => 'application/json'], (string)json_encode(['error' => 'invalid_grant'])),
        ]);
        $logRecords = $this->haveLogRecording();

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
        $this->assertTrue($logRecords->hasWarningThatContains(sprintf('"%s"', static::IDENTITY_PROVIDER)));
    }

    public function testGivenTheIdentityProviderRejectsTheCodeWhenGettingTheResourceOwnerThenTheWarningCarriesNoResponseBody(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new Response(400, ['Content-Type' => 'application/json'], (string)json_encode([
                'error' => 'invalid_grant',
                'error_description' => 'Code not valid',
                'code' => static::CODE,
            ])),
        ]);
        $logRecords = $this->haveLogRecording();

        // Act
        $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner($this->createRequestTransfer(static::WEB_REDIRECT_URI));

        // Assert
        $this->assertTrue($logRecords->hasWarningThatPasses(
            fn (array|LogRecord $logRecord): bool => array_keys($logRecord['context']) === [static::LOG_CONTEXT_EXCEPTION],
        ));
    }

    public function testGivenTheIdentityProviderIsUnreachableWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturnedAndAnErrorNamesTheProvider(): void
    {
        // Arrange
        $this->setIdentityProvider([
            new ConnectException('Connection refused', new Request('POST', 'https://idp.example.com/token')),
        ]);
        $logRecords = $this->haveLogRecording();

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
        $this->assertTrue($logRecords->hasErrorThatContains(sprintf('"%s"', static::IDENTITY_PROVIDER)));
    }

    /**
     * @return array<string, array{bool|string}>
     */
    public static function emailNotVerifiedDataProvider(): array
    {
        return [
            'boolean false' => [false],
            'string false' => ['false'],
        ];
    }

    /**
     * @dataProvider emailNotVerifiedDataProvider
     */
    public function testGivenAnEmailTheIdentityProviderMarksNotVerifiedWhenGettingTheResourceOwnerThenNoResourceOwnerIsReturnedAndAWarningNamesTheProvider(
        bool|string $emailVerified
    ): void {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
            'email_verified' => $emailVerified,
        ]));
        $logRecords = $this->haveLogRecording();

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertFalse($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertNull($resourceOwnerResponseTransfer->getResourceOwner());
        $this->assertTrue($logRecords->hasWarningThatContains(sprintf('"%s"', static::IDENTITY_PROVIDER)));
    }

    /**
     * @return array<string, array{bool|string}>
     */
    public static function emailVerifiedDataProvider(): array
    {
        return [
            'boolean true' => [true],
            'string true' => ['true'],
        ];
    }

    /**
     * @dataProvider emailVerifiedDataProvider
     */
    public function testGivenAnEmailTheIdentityProviderMarksVerifiedWhenGettingTheResourceOwnerThenTheResourceOwnerIsReturned(
        bool|string $emailVerified
    ): void {
        // Arrange
        $this->setIdentityProvider($this->tester->createSuccessfulIdentityProviderResponses([
            'sub' => static::EXTERNAL_ID,
            'email' => static::EMAIL,
            'email_verified' => $emailVerified,
        ]));

        // Act
        $resourceOwnerResponseTransfer = $this->createKnpuUserIdentityProviderClientStrategyPlugin()->getResourceOwner(
            $this->createRequestTransfer(static::WEB_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($resourceOwnerResponseTransfer->getIsSuccessful());
        $this->assertSame(static::EMAIL, $resourceOwnerResponseTransfer->getResourceOwnerOrFail()->getEmail());
    }

    /**
     * The exchanger logs through the process-wide application logger, so the test handler is added to that logger
     * and removed after the test.
     */
    protected function haveLogRecording(): TestHandler
    {
        $logger = LoggerFactory::getInstance();
        $this->assertInstanceOf(MonologLogger::class, $logger);

        $this->recordingLogger = $logger;
        $this->recordingLoggerHandlers = $logger->getHandlers();

        $testHandler = new TestHandler();
        $logger->pushHandler($testHandler);

        return $testHandler;
    }

    protected function _after(): void
    {
        $this->recordingLogger?->setHandlers($this->recordingLoggerHandlers);
        $this->recordingLogger = null;

        parent::_after();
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

    protected function createKnpuUserIdentityProviderClientStrategyPlugin(): KnpuUserIdentityProviderClientStrategyPlugin
    {
        $knpuUserIdentityProviderClientStrategyPlugin = new KnpuUserIdentityProviderClientStrategyPlugin();
        $knpuUserIdentityProviderClientStrategyPlugin->setBusinessFactory($this->tester->getFactory());

        return $knpuUserIdentityProviderClientStrategyPlugin;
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
