<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\AuthRestApi;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuCustomerIdentityProviderAuthorizationStrategyPlugin extends AbstractPlugin implements IdentityProviderAuthorizationStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true when the identity provider is enabled for the Storefront API in the current store and has a KnpU client.
     *
     * @api
     */
    public function isApplicable(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): bool {
        return $this->getBusinessFactory()
            ->createStorefrontApiAuthorizationRequestCreator()
            ->isApplicable($identityProviderAuthorizationRequestTransfer);
    }

    /**
     * {@inheritDoc}
     * - Builds the authorization URL with the KnpU client of the identity provider. KnpU runs stateless.
     * - The state is `<statePrefix>_` followed by 32 random hexadecimal characters.
     * - Returns `isSuccessful=false` when the identity provider is not enabled for the Storefront API in the current store or has no KnpU client.
     *
     * @api
     */
    public function createAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        return $this->getBusinessFactory()
            ->createStorefrontApiAuthorizationRequestCreator()
            ->createAuthorizationRequest($identityProviderAuthorizationRequestTransfer);
    }
}
