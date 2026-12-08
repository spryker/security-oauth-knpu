<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu;

use Generated\Shared\Transfer\ConfigurationScopeTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Spryker\Shared\Log\LoggerTrait;
use Spryker\Zed\Kernel\AbstractBundleConfig;

class SecurityOauthKnpuConfig extends AbstractBundleConfig
{
    use LoggerTrait;

    protected const string URL_MERCHANT_PORTAL_LOGIN = '/security-merchant-portal-gui/login';

    /**
     * @uses \Spryker\Zed\SecurityGui\SecurityGuiConfig::LOGIN_PATH
     */
    protected const string URL_ZED_LOGIN = '/security-gui/login';

    protected const string CONFIGURATION_KEY_MERCHANT_PORTAL_PROVIDERS = 'integrations:federated_authentication:merchant_portal:providers';

    protected const string CONFIGURATION_KEY_BACKOFFICE_PROVIDERS = 'integrations:federated_authentication:backoffice:providers';

    /**
     * Specification:
     * - Configuration key of the identity providers enabled for the Storefront API.
     * - The identity providers are listed, the sign-in URLs are built and the codes are exchanged from this value.
     *
     * @api
     */
    public const string CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS = 'integrations:federated_authentication:storefront_api:providers';

    /**
     * Specification:
     * - Configuration key of the identity providers enabled for the Backend API.
     * - The identity providers are listed, the sign-in URLs are built and the codes are exchanged from this value.
     *
     * @api
     */
    public const string CONFIGURATION_KEY_BACKEND_API_PROVIDERS = 'integrations:federated_authentication:backend_api:providers';

    /**
     * @uses \Spryker\Shared\Configuration\ConfigurationConstants::SCOPE_GLOBAL
     */
    protected const string CONFIGURATION_SCOPE_GLOBAL = 'global';

    protected const string PROVIDER_KEY_CLIENT_NAME = 'client_name';

    protected const string PROVIDER_KEY_REDIRECT_URIS = 'redirect_uris';

    /**
     * Specification:
     * - Returns the URL of the Zed backoffice login page.
     * - Used for redirecting after OAuth initiation errors.
     *
     * @api
     */
    public function getUrlZedLogin(): string
    {
        return static::URL_ZED_LOGIN;
    }

    /**
     * Specification:
     * - Returns the URL of the Merchant Portal login page.
     * - Used for redirecting after OAuth initiation errors.
     *
     * @api
     */
    public function getUrlMerchantPortalLogin(): string
    {
        return static::URL_MERCHANT_PORTAL_LOGIN;
    }

    /**
     * Specification:
     * - Returns the list of OAuth provider configs for Merchant Portal users.
     * - Reads provider entries from the Back Office configuration.
     * - Returns an empty array when no providers are configured.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getMerchantUserProviderConfigs(): array
    {
        return $this->getProviderConfigs(static::CONFIGURATION_KEY_MERCHANT_PORTAL_PROVIDERS);
    }

    /**
     * Specification:
     * - Returns the OAuth provider config for Zed backoffice users.
     * - Reads provider entries from the Back Office configuration.
     * - Returns an empty array when no provider is configured.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getZedUserProviderConfigs(): array
    {
        return $this->getProviderConfigs(static::CONFIGURATION_KEY_BACKOFFICE_PROVIDERS);
    }

    /**
     * Specification:
     * - Returns the OAuth provider configs enabled for the Storefront API.
     * - Reads provider entries from the Back Office configuration without a scope. The configuration value request expander
     *   plugins add the store of the request, for example of a Backend Gateway call; the read falls back to the global value.
     * - Defaults the state prefix to the client name.
     * - Keeps only the string entries of `redirect_uris`; any other value results in no approved redirect URI.
     * - Returns an empty array when no providers are configured or the value is not a JSON list.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getStorefrontApiProviderConfigs(): array
    {
        return $this->getProviderConfigs(static::CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS);
    }

    /**
     * Specification:
     * - Returns the OAuth provider configs of the Storefront API from the global value.
     * - Reads with an explicit `global` scope, so no configuration value request expander plugin adds a store.
     * - The Backend API rejects a client name of this list.
     * - Maps the entries as `getStorefrontApiProviderConfigs()` does.
     * - Returns an empty array when no providers are configured or the value is not a JSON list.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getGlobalStorefrontApiProviderConfigs(): array
    {
        return $this->getProviderConfigs(
            static::CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS,
            [(new ConfigurationScopeTransfer())->setKey(static::CONFIGURATION_SCOPE_GLOBAL)],
        );
    }

    /**
     * Specification:
     * - Returns the OAuth provider configs enabled for the Backend API.
     * - Reads provider entries from the global value of the Back Office configuration; the Backend API has no store.
     * - Defaults the state prefix to the client name.
     * - Keeps only the string entries of `redirect_uris`; any other value results in no approved redirect URI.
     * - Returns an empty array when no providers are configured or the value is not a JSON list.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getBackendApiProviderConfigs(): array
    {
        return $this->getProviderConfigs(static::CONFIGURATION_KEY_BACKEND_API_PROVIDERS);
    }

    /**
     * @param array<\Generated\Shared\Transfer\ConfigurationScopeTransfer> $configurationScopeTransfers
     *
     * @return array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    protected function getProviderConfigs(string $configurationKey, array $configurationScopeTransfers = []): array
    {
        $providers = json_decode((string)$this->getModuleConfig($configurationKey, '[]', $configurationScopeTransfers), true);

        if (!is_array($providers)) {
            $this->getLogger()->error(sprintf(
                'The identity provider configuration "%s" is not a JSON list (%s); no provider is enabled.',
                $configurationKey,
                json_last_error_msg(),
            ));

            return [];
        }

        $oauthKnpuProviderConfigTransfers = [];

        foreach ($providers as $provider) {
            if (!is_array($provider)) {
                $this->getLogger()->error(sprintf('An entry of the identity provider configuration "%s" is not a JSON object; it is skipped.', $configurationKey));

                continue;
            }

            if (!$this->hasClientName($provider)) {
                $this->getLogger()->error(sprintf('An entry of the identity provider configuration "%s" has no client_name; it is skipped.', $configurationKey));

                continue;
            }

            $oauthKnpuProviderConfigTransfers[] = $this->mapProviderToOauthKnpuProviderConfigTransfer($provider);
        }

        return $oauthKnpuProviderConfigTransfers;
    }

    /**
     * @param array<mixed> $provider
     */
    protected function hasClientName(array $provider): bool
    {
        $clientName = $provider[static::PROVIDER_KEY_CLIENT_NAME] ?? null;

        return is_string($clientName) && $clientName !== '';
    }

    /**
     * @param array<string, mixed> $provider
     */
    protected function mapProviderToOauthKnpuProviderConfigTransfer(array $provider): OauthKnpuProviderConfigTransfer
    {
        $provider[static::PROVIDER_KEY_REDIRECT_URIS] = $this->filterRedirectUris(
            $provider[static::PROVIDER_KEY_REDIRECT_URIS] ?? null,
        );

        $oauthKnpuProviderConfigTransfer = (new OauthKnpuProviderConfigTransfer())->fromArray($provider, true);

        if (!$oauthKnpuProviderConfigTransfer->getStatePrefix()) {
            $oauthKnpuProviderConfigTransfer->setStatePrefix($oauthKnpuProviderConfigTransfer->getClientNameOrFail());
        }

        return $oauthKnpuProviderConfigTransfer;
    }

    /**
     * @return list<string>
     */
    protected function filterRedirectUris(mixed $redirectUris): array
    {
        if (!is_array($redirectUris)) {
            return [];
        }

        return array_values(array_filter($redirectUris, 'is_string'));
    }
}
