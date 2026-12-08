<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Builder;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;

interface AuthorizationUrlBuilderInterface
{
    public function buildAuthorizationUrl(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer;
}
