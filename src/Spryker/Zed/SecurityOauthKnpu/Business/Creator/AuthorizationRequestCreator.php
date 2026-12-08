<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Creator;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Spryker\Shared\Log\LoggerTrait;
use Spryker\Zed\SecurityOauthKnpu\Business\Builder\AuthorizationUrlBuilderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\ProviderConfigReaderInterface;

class AuthorizationRequestCreator implements AuthorizationRequestCreatorInterface
{
    use LoggerTrait;

    public function __construct(
        protected ProviderConfigReaderInterface $providerConfigReader,
        protected AuthorizationUrlBuilderInterface $authorizationUrlBuilder,
    ) {
    }

    public function isApplicable(IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer): bool
    {
        $identityProvider = $identityProviderAuthorizationRequestTransfer->getIdentityProvider();

        if ($identityProvider === null) {
            return false;
        }

        return $this->providerConfigReader->findProviderConfig($identityProvider) !== null;
    }

    public function createAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        $identityProvider = $identityProviderAuthorizationRequestTransfer->getIdentityProviderOrFail();
        $oauthKnpuProviderConfigTransfer = $this->providerConfigReader->findProviderConfig($identityProvider);

        if ($oauthKnpuProviderConfigTransfer === null) {
            $this->getLogger()->warning(sprintf('Identity provider "%s" is not enabled for this API.', $identityProvider));

            return (new IdentityProviderAuthorizationResponseTransfer())->setIsSuccessful(false);
        }

        return $this->authorizationUrlBuilder->buildAuthorizationUrl($oauthKnpuProviderConfigTransfer, $identityProviderAuthorizationRequestTransfer);
    }
}
