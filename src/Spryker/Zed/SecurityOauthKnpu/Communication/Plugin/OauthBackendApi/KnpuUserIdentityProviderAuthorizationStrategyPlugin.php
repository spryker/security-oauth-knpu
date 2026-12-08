<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuUserIdentityProviderAuthorizationStrategyPlugin extends AbstractPlugin implements IdentityProviderAuthorizationStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true when the identity provider is enabled for the Backend API and has a KnpU client.
     *
     * @api
     */
    public function isApplicable(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): bool {
        return $this->getBusinessFactory()
            ->createBackendApiAuthorizationRequestCreator()
            ->isApplicable($identityProviderAuthorizationRequestTransfer);
    }

    /**
     * {@inheritDoc}
     * - Builds the authorization URL with the KnpU client of the identity provider. KnpU runs stateless.
     * - The state is `<statePrefix>_` followed by 32 random hexadecimal characters.
     * - Returns `isSuccessful=false` when the identity provider is not enabled for the Backend API or has no KnpU client.
     *
     * @api
     */
    public function createAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        return $this->getBusinessFactory()
            ->createBackendApiAuthorizationRequestCreator()
            ->createAuthorizationRequest($identityProviderAuthorizationRequestTransfer);
    }
}
