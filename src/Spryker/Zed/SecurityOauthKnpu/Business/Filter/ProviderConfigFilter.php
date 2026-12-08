<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Filter;

use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Spryker\Shared\Log\LoggerTrait;

class ProviderConfigFilter implements ProviderConfigFilterInterface
{
    use LoggerTrait;

    public function __construct(protected ClientRegistry $clientRegistry)
    {
    }

    /**
     * @param array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer> $oauthKnpuProviderConfigTransfers
     *
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function filterByKnpuClients(
        string $configurationKey,
        string $knpuConfigurationFile,
        array $oauthKnpuProviderConfigTransfers
    ): array {
        $enabledClientKeys = $this->clientRegistry->getEnabledClientKeys();
        $filteredOauthKnpuProviderConfigTransfers = [];

        foreach ($oauthKnpuProviderConfigTransfers as $oauthKnpuProviderConfigTransfer) {
            if (in_array($oauthKnpuProviderConfigTransfer->getClientName(), $enabledClientKeys, true)) {
                $filteredOauthKnpuProviderConfigTransfers[] = $oauthKnpuProviderConfigTransfer;

                continue;
            }

            $this->getLogger()->error(sprintf(
                'Identity provider "%s" is enabled in "%s" but has no KnpU client in %s; it is not used.',
                $oauthKnpuProviderConfigTransfer->getClientName(),
                $configurationKey,
                $knpuConfigurationFile,
            ));
        }

        return $filteredOauthKnpuProviderConfigTransfers;
    }

    /**
     * @param array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer> $oauthKnpuProviderConfigTransfers
     * @param array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer> $otherApiOauthKnpuProviderConfigTransfers
     *
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function filterByOtherApiGroup(
        string $configurationKey,
        array $oauthKnpuProviderConfigTransfers,
        string $otherApiConfigurationKey,
        array $otherApiOauthKnpuProviderConfigTransfers
    ): array {
        $otherApiClientNames = array_map(
            static fn (OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer): ?string => $oauthKnpuProviderConfigTransfer->getClientName(),
            $otherApiOauthKnpuProviderConfigTransfers,
        );
        $filteredOauthKnpuProviderConfigTransfers = [];

        foreach ($oauthKnpuProviderConfigTransfers as $oauthKnpuProviderConfigTransfer) {
            if (!in_array($oauthKnpuProviderConfigTransfer->getClientName(), $otherApiClientNames, true)) {
                $filteredOauthKnpuProviderConfigTransfers[] = $oauthKnpuProviderConfigTransfer;

                continue;
            }

            $this->getLogger()->error(sprintf(
                'Identity provider "%s" is enabled in "%s" and in "%s". A KnpU client must serve one API only, so it is not used for "%s".',
                $oauthKnpuProviderConfigTransfer->getClientName(),
                $configurationKey,
                $otherApiConfigurationKey,
                $configurationKey,
            ));
        }

        return $filteredOauthKnpuProviderConfigTransfers;
    }
}
