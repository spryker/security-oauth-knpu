<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\UserIdentityProviderPluginInterface;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuUserIdentityProviderPlugin extends AbstractPlugin implements UserIdentityProviderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Reads the identity providers enabled for the Backend API from the global value of the Back Office configuration
     *   (`integrations:federated_authentication:backend_api:providers`).
     * - Leaves out providers without a KnpU client in `config/GlueBackend/packages/knpu_oauth2_client.yaml` and logs the misconfiguration.
     * - Leaves out providers whose client name is also enabled for the Storefront API and logs the misconfiguration.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
     */
    public function getIdentityProviders(): array
    {
        return $this->getBusinessFactory()
            ->createBackendApiIdentityProviderReader()
            ->getIdentityProviders();
    }
}
