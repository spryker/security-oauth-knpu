<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi;

use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerResponseTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class KnpuUserIdentityProviderClientStrategyPlugin extends AbstractPlugin implements IdentityProviderClientStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true when the identity provider is enabled for the Backend API and has a KnpU client.
     *
     * @api
     */
    public function isApplicable(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): bool
    {
        return $this->getBusinessFactory()
            ->createBackendApiResourceOwnerReader()
            ->isApplicable($resourceOwnerRequestTransfer);
    }

    /**
     * {@inheritDoc}
     * - Exchanges the code with the KnpU client of the identity provider, the code verifier and the redirect URI.
     * - Takes the email only from the `email` or `mail` claim, never from `preferred_username`.
     * - Returns `isSuccessful=false` and logs the reason when the identity provider is not enabled, the exchange fails
     *   or the resource owner has no id.
     *
     * @api
     */
    public function getResourceOwner(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): ResourceOwnerResponseTransfer
    {
        return $this->getBusinessFactory()
            ->createBackendApiResourceOwnerReader()
            ->getResourceOwner($resourceOwnerRequestTransfer);
    }
}
