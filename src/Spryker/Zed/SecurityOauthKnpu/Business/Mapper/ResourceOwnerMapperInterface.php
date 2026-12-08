<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Mapper;

use Generated\Shared\Transfer\ResourceOwnerTransfer;
use League\OAuth2\Client\Provider\ResourceOwnerInterface;

interface ResourceOwnerMapperInterface
{
    public function mapResourceOwnerToResourceOwnerTransfer(
        ResourceOwnerInterface $resourceOwner,
        string $provider,
        ResourceOwnerTransfer $resourceOwnerTransfer
    ): ResourceOwnerTransfer;
}
