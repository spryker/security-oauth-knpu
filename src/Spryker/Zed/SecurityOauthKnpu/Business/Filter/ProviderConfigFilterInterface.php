<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Filter;

interface ProviderConfigFilterInterface
{
    /**
     * @param array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer> $oauthKnpuProviderConfigTransfers
     *
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function filterByKnpuClients(
        string $configurationKey,
        string $knpuConfigurationFile,
        array $oauthKnpuProviderConfigTransfers
    ): array;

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
    ): array;
}
