<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Reader;

use Generated\Shared\Transfer\IdentityProviderTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;

class IdentityProviderReader implements IdentityProviderReaderInterface
{
    public function __construct(protected ProviderConfigReaderInterface $providerConfigReader)
    {
    }

    /**
     * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
     */
    public function getIdentityProviders(): array
    {
        $identityProviderTransfers = [];

        foreach ($this->providerConfigReader->getProviderConfigs() as $oauthKnpuProviderConfigTransfer) {
            $identityProviderTransfers[] = $this->mapOauthKnpuProviderConfigTransferToIdentityProviderTransfer(
                $oauthKnpuProviderConfigTransfer,
                new IdentityProviderTransfer(),
            );
        }

        return $identityProviderTransfers;
    }

    protected function mapOauthKnpuProviderConfigTransferToIdentityProviderTransfer(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        IdentityProviderTransfer $identityProviderTransfer,
    ): IdentityProviderTransfer {
        return $identityProviderTransfer
            ->setName($oauthKnpuProviderConfigTransfer->getClientNameOrFail())
            ->setLinkText($oauthKnpuProviderConfigTransfer->getLinkText())
            ->setRedirectUris($oauthKnpuProviderConfigTransfer->getRedirectUris());
    }
}
