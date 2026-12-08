<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\AuthRestApi;

use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuCustomerIdentityProviderPlugin extends AbstractPlugin implements CustomerIdentityProviderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Reads the identity providers enabled for the Storefront API in the current store from the Back Office configuration
     *   (`integrations:federated_authentication:storefront_api:providers`).
     * - Leaves out providers without a KnpU client in `config/Zed/packages/knpu_oauth2_client.yaml` and logs the misconfiguration.
     * - Leaves out providers whose client name is also enabled for the Backend API and logs the misconfiguration.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
     */
    public function getIdentityProviders(): array
    {
        return $this->getBusinessFactory()
            ->createStorefrontApiIdentityProviderReader()
            ->getIdentityProviders();
    }
}
