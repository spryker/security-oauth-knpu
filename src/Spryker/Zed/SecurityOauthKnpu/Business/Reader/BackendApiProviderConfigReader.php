<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Reader;

use Spryker\Zed\SecurityOauthKnpu\Business\Filter\ProviderConfigFilterInterface;
use Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig;

class BackendApiProviderConfigReader extends AbstractApiProviderConfigReader
{
    protected const string KNPU_CONFIGURATION_FILE = 'config/GlueBackend/packages/knpu_oauth2_client.yaml';

    public function __construct(
        protected SecurityOauthKnpuConfig $securityOauthKnpuConfig,
        protected ProviderConfigFilterInterface $providerConfigFilter,
    ) {
    }

    /**
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getProviderConfigs(): array
    {
        $oauthKnpuProviderConfigTransfers = $this->providerConfigFilter->filterByKnpuClients(
            SecurityOauthKnpuConfig::CONFIGURATION_KEY_BACKEND_API_PROVIDERS,
            static::KNPU_CONFIGURATION_FILE,
            $this->securityOauthKnpuConfig->getBackendApiProviderConfigs(),
        );

        return $this->providerConfigFilter->filterByOtherApiGroup(
            SecurityOauthKnpuConfig::CONFIGURATION_KEY_BACKEND_API_PROVIDERS,
            $oauthKnpuProviderConfigTransfers,
            SecurityOauthKnpuConfig::CONFIGURATION_KEY_STOREFRONT_API_PROVIDERS,
            $this->securityOauthKnpuConfig->getGlobalStorefrontApiProviderConfigs(),
        );
    }
}
