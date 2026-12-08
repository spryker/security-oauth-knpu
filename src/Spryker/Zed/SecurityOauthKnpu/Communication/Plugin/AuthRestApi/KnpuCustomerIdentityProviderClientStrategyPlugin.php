<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\AuthRestApi;

use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerResponseTransfer;
use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuCustomerIdentityProviderClientStrategyPlugin extends AbstractPlugin implements IdentityProviderClientStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true when the identity provider is enabled for the Storefront API in the current store and has a KnpU client.
     *
     * @api
     */
    public function isApplicable(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): bool
    {
        return $this->getBusinessFactory()
            ->createStorefrontApiResourceOwnerReader()
            ->isApplicable($resourceOwnerRequestTransfer);
    }

    /**
     * {@inheritDoc}
     * - Exchanges the code with the KnpU client of the identity provider, the code verifier and the redirect URI.
     * - Returns `isSuccessful=false` and logs the reason when the identity provider is not enabled, the exchange fails
     *   or the resource owner has no id.
     *
     * @api
     */
    public function getResourceOwner(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): ResourceOwnerResponseTransfer
    {
        return $this->getBusinessFactory()
            ->createStorefrontApiResourceOwnerReader()
            ->getResourceOwner($resourceOwnerRequestTransfer);
    }
}
