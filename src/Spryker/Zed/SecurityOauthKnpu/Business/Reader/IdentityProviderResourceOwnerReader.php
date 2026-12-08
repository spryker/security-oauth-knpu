<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Reader;

use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerResponseTransfer;
use Spryker\Shared\Log\LoggerTrait;
use Spryker\Zed\SecurityOauthKnpu\Business\Exchanger\AuthorizationCodeExchangerInterface;

class IdentityProviderResourceOwnerReader implements IdentityProviderResourceOwnerReaderInterface
{
    use LoggerTrait;

    public function __construct(
        protected ProviderConfigReaderInterface $providerConfigReader,
        protected AuthorizationCodeExchangerInterface $authorizationCodeExchanger,
    ) {
    }

    public function isApplicable(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): bool
    {
        $provider = $resourceOwnerRequestTransfer->getProvider();

        if ($provider === null) {
            return false;
        }

        return $this->providerConfigReader->findProviderConfig($provider) !== null;
    }

    public function getResourceOwner(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): ResourceOwnerResponseTransfer
    {
        $resourceOwnerResponseTransfer = (new ResourceOwnerResponseTransfer())->setIsSuccessful(false);
        $provider = $resourceOwnerRequestTransfer->getProviderOrFail();
        $oauthKnpuProviderConfigTransfer = $this->providerConfigReader->findProviderConfig($provider);

        if ($oauthKnpuProviderConfigTransfer === null) {
            $this->getLogger()->warning(sprintf('Identity provider "%s" is not enabled for this API.', $provider));

            return $resourceOwnerResponseTransfer;
        }

        $resourceOwnerTransfer = $this->authorizationCodeExchanger->exchangeAuthorizationCode(
            $oauthKnpuProviderConfigTransfer,
            $resourceOwnerRequestTransfer,
        );

        if ($resourceOwnerTransfer === null) {
            return $resourceOwnerResponseTransfer;
        }

        return $resourceOwnerResponseTransfer
            ->setIsSuccessful(true)
            ->setResourceOwner($resourceOwnerTransfer);
    }
}
