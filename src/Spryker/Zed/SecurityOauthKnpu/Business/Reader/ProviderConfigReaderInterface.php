<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Reader;

use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;

interface ProviderConfigReaderInterface
{
    /**
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    public function getProviderConfigs(): array;

    public function findProviderConfig(string $identityProvider): ?OauthKnpuProviderConfigTransfer;
}
