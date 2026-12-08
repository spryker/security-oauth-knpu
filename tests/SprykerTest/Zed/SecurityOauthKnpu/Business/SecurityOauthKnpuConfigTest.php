<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group SecurityOauthKnpuConfigTest
 * Add your own group annotations below this line
 */
class SecurityOauthKnpuConfigTest extends Unit
{
    protected const string CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS = 'integrations:federated_authentication:storefront_api:providers';

    protected const string CONFIGURATION_KEY_BACKOFFICE_PROVIDERS = 'integrations:federated_authentication:backoffice:providers';

    protected const string CONFIGURATION_KEY_BACKEND_API_PROVIDERS = 'integrations:federated_authentication:backend_api:providers';

    protected const string BACKEND_API_CLIENT_NAME = 'sso_backend_api_keycloak';

    protected const string CONFIGURATION_SCOPE_GLOBAL = 'global';

    protected const string CLIENT_NAME = 'sso_api_keycloak';

    protected const string WEB_REDIRECT_URI = 'https://shop.example.com/auth/callback';

    protected const string APP_REDIRECT_URI = 'com.example.shop:/oauth2redirect';

    protected SecurityOauthKnpuBusinessTester $tester;

    public function testWhenGettingStorefrontApiProviderConfigsThenTheValueIsReadWithoutScopes(): void
    {
        // Arrange
        $moduleConfigCalls = [];
        $config = $this->createConfigWithModuleConfigCallback(
            static function (string $key, mixed $default = null, array $configurationScopes = []) use (&$moduleConfigCalls): string {
                $moduleConfigCalls[] = [$key, $configurationScopes];

                return '[]';
            },
        );

        // Act
        $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertSame([[static::CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS, []]], $moduleConfigCalls);
    }

    public function testWhenGettingGlobalStorefrontApiProviderConfigsThenTheValueIsReadWithAnExplicitGlobalScope(): void
    {
        // Arrange
        $moduleConfigCalls = [];
        $config = $this->createConfigWithModuleConfigCallback(
            static function (string $key, mixed $default = null, array $configurationScopes = []) use (&$moduleConfigCalls): string {
                $moduleConfigCalls[] = [$key, $configurationScopes];

                return '[]';
            },
        );

        // Act
        $config->getGlobalStorefrontApiProviderConfigs();

        // Assert
        $this->assertCount(1, $moduleConfigCalls);
        [$key, $configurationScopes] = $moduleConfigCalls[0];
        $this->assertSame(static::CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS, $key);
        $this->assertCount(1, $configurationScopes);
        $this->assertSame(static::CONFIGURATION_SCOPE_GLOBAL, $configurationScopes[0]->getKey());
        $this->assertNull($configurationScopes[0]->getIdentifier());
    }

    public function testGivenAProviderWithRedirectUrisWhenGettingStorefrontApiProviderConfigsThenTheProviderIsMapped(): void
    {
        // Arrange
        $config = $this->createConfigReturningProviders([
            [
                'client_name' => static::CLIENT_NAME,
                'state_prefix' => 'kc',
                'link_text' => 'Sign in with Keycloak',
                'scopes' => ['openid', 'email'],
                'redirect_uris' => [static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI],
            ],
        ]);

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertCount(1, $oauthKnpuProviderConfigTransfers);
        $this->assertSame(static::CLIENT_NAME, $oauthKnpuProviderConfigTransfers[0]->getClientName());
        $this->assertSame('kc', $oauthKnpuProviderConfigTransfers[0]->getStatePrefix());
        $this->assertSame('Sign in with Keycloak', $oauthKnpuProviderConfigTransfers[0]->getLinkText());
        $this->assertSame(['openid', 'email'], $oauthKnpuProviderConfigTransfers[0]->getScopes());
        $this->assertSame([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI], $oauthKnpuProviderConfigTransfers[0]->getRedirectUris());
    }

    public function testGivenAProviderWithoutStatePrefixWhenGettingStorefrontApiProviderConfigsThenTheClientNameIsUsed(): void
    {
        // Arrange
        $config = $this->createConfigReturningProviders([
            ['client_name' => static::CLIENT_NAME, 'redirect_uris' => [static::WEB_REDIRECT_URI]],
        ]);

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertSame(static::CLIENT_NAME, $oauthKnpuProviderConfigTransfers[0]->getStatePrefix());
    }

    public function testGivenRedirectUrisThatAreNotAListWhenGettingStorefrontApiProviderConfigsThenNoRedirectUriIsApproved(): void
    {
        // Arrange
        $config = $this->createConfigReturningProviders([
            ['client_name' => static::CLIENT_NAME, 'redirect_uris' => static::WEB_REDIRECT_URI],
        ]);

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertSame([], $oauthKnpuProviderConfigTransfers[0]->getRedirectUris());
    }

    public function testGivenRedirectUrisWithNonStringEntriesWhenGettingStorefrontApiProviderConfigsThenOnlyStringsAreApproved(): void
    {
        // Arrange
        $config = $this->createConfigReturningProviders([
            ['client_name' => static::CLIENT_NAME, 'redirect_uris' => [static::WEB_REDIRECT_URI, 42, null, ['nested']]],
        ]);

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertSame([static::WEB_REDIRECT_URI], $oauthKnpuProviderConfigTransfers[0]->getRedirectUris());
    }

    public function testGivenAValueThatIsNotAJsonListWhenGettingStorefrontApiProviderConfigsThenNoProviderIsReturned(): void
    {
        // Arrange
        $config = $this->createConfigWithModuleConfigCallback(static fn (): string => '{not json');

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getStorefrontApiProviderConfigs();

        // Assert
        $this->assertSame([], $oauthKnpuProviderConfigTransfers);
    }

    public function testGivenAnEntryWithoutAClientNameWhenGettingBackendApiProviderConfigsThenOnlyTheEntriesWithAClientNameAreReturned(): void
    {
        // Arrange
        $config = $this->createConfigReturningProviders([
            ['link_text' => 'Sign in'],
            ['client_name' => '', 'state_prefix' => 'kcb'],
            ['client_name' => static::BACKEND_API_CLIENT_NAME],
        ]);

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getBackendApiProviderConfigs();

        // Assert
        $this->assertCount(1, $oauthKnpuProviderConfigTransfers);
        $this->assertSame(static::BACKEND_API_CLIENT_NAME, $oauthKnpuProviderConfigTransfers[0]->getClientName());
    }

    public function testGivenABackofficeProviderWhenGettingZedUserProviderConfigsThenTheGlobalValueIsReadWithoutScopes(): void
    {
        // Arrange
        $moduleConfigCalls = [];
        $config = $this->createConfigWithModuleConfigCallback(
            static function (string $key, mixed $default = null, array $configurationScopes = []) use (&$moduleConfigCalls): string {
                $moduleConfigCalls[] = [$key, $configurationScopes];

                return json_encode([['client_name' => 'sso_zed', 'link_text' => 'Login with SSO']], JSON_THROW_ON_ERROR);
            },
        );

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getZedUserProviderConfigs();

        // Assert
        $this->assertSame([[static::CONFIGURATION_KEY_BACKOFFICE_PROVIDERS, []]], $moduleConfigCalls);
        $this->assertSame('sso_zed', $oauthKnpuProviderConfigTransfers[0]->getClientName());
        $this->assertSame('sso_zed', $oauthKnpuProviderConfigTransfers[0]->getStatePrefix());
        $this->assertSame([], $oauthKnpuProviderConfigTransfers[0]->getRedirectUris());
    }

    public function testWhenGettingBackendApiProviderConfigsThenTheGlobalBackendApiValueIsRead(): void
    {
        // Arrange
        $moduleConfigCalls = [];
        $config = $this->createConfigWithModuleConfigCallback(
            static function (string $key, mixed $default = null, array $configurationScopes = []) use (&$moduleConfigCalls): string {
                $moduleConfigCalls[] = [$key, $configurationScopes];

                return json_encode([['client_name' => static::BACKEND_API_CLIENT_NAME, 'redirect_uris' => [static::WEB_REDIRECT_URI]]], JSON_THROW_ON_ERROR);
            },
        );

        // Act
        $oauthKnpuProviderConfigTransfers = $config->getBackendApiProviderConfigs();

        // Assert
        $this->assertSame([[static::CONFIGURATION_KEY_BACKEND_API_PROVIDERS, []]], $moduleConfigCalls);
        $this->assertSame(static::BACKEND_API_CLIENT_NAME, $oauthKnpuProviderConfigTransfers[0]->getClientName());
        $this->assertSame([static::WEB_REDIRECT_URI], $oauthKnpuProviderConfigTransfers[0]->getRedirectUris());
    }

    /**
     * @param array<array<string, mixed>> $providers
     */
    protected function createConfigReturningProviders(array $providers): SecurityOauthKnpuConfig
    {
        $providersJson = json_encode($providers, JSON_THROW_ON_ERROR);

        return $this->createConfigWithModuleConfigCallback(static fn (): string => $providersJson);
    }

    protected function createConfigWithModuleConfigCallback(callable $moduleConfigCallback): SecurityOauthKnpuConfig
    {
        $config = $this->getMockBuilder(SecurityOauthKnpuConfig::class)
            ->onlyMethods(['getModuleConfig'])
            ->getMock();

        $config->method('getModuleConfig')->willReturnCallback($moduleConfigCallback);

        return $config;
    }
}
