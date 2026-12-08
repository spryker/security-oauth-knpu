<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Exchanger;

use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;

interface AuthorizationCodeExchangerInterface
{
    public function exchangeAuthorizationCode(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer
    ): ?ResourceOwnerTransfer;
}
