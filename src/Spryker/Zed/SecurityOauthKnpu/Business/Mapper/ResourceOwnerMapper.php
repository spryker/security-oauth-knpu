<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Mapper;

use Generated\Shared\Transfer\ResourceOwnerTransfer;
use League\OAuth2\Client\Provider\ResourceOwnerInterface;
use Spryker\Shared\Log\LoggerTrait;

class ResourceOwnerMapper implements ResourceOwnerMapperInterface
{
    use LoggerTrait;

    protected const string CLAIM_EMAIL = 'email';

    protected const string CLAIM_MAIL = 'mail';

    protected const string CLAIM_GIVEN_NAME = 'given_name';

    protected const string CLAIM_FAMILY_NAME = 'family_name';

    protected const string CLAIM_NAME = 'name';

    public function mapResourceOwnerToResourceOwnerTransfer(
        ResourceOwnerInterface $resourceOwner,
        string $provider,
        ResourceOwnerTransfer $resourceOwnerTransfer
    ): ResourceOwnerTransfer {
        $resourceOwnerTransfer
            ->setId((string)$resourceOwner->getId())
            ->setProvider($provider)
            ->setEmail($this->extractEmail($resourceOwner, $provider));

        return $this->mapNames($resourceOwner->toArray(), $resourceOwnerTransfer);
    }

    protected function extractEmail(ResourceOwnerInterface $resourceOwner, string $provider): ?string
    {
        $claims = $resourceOwner->toArray();
        $email = $this->findEmail($resourceOwner, $claims);

        if ($email === null) {
            $this->getLogger()->error(sprintf(
                'Identity provider "%s" returned no recognisable email claim. Available claim keys: [%s]',
                $provider,
                implode(', ', array_keys($claims)),
            ));
        }

        return $email;
    }

    /**
     * @param array<string, mixed> $claims
     */
    protected function findEmail(ResourceOwnerInterface $resourceOwner, array $claims): ?string
    {
        $email = method_exists($resourceOwner, 'getEmail')
            ? $resourceOwner->getEmail()
            : ($claims[static::CLAIM_EMAIL] ?? $claims[static::CLAIM_MAIL] ?? null);

        return $email !== null ? trim($email) : null;
    }

    /**
     * @param array<string, mixed> $claims
     */
    protected function mapNames(array $claims, ResourceOwnerTransfer $resourceOwnerTransfer): ResourceOwnerTransfer
    {
        if (isset($claims[static::CLAIM_GIVEN_NAME])) {
            $resourceOwnerTransfer->setFirstName($claims[static::CLAIM_GIVEN_NAME]);
        }

        if (isset($claims[static::CLAIM_FAMILY_NAME])) {
            $resourceOwnerTransfer->setLastName($claims[static::CLAIM_FAMILY_NAME]);
        }

        if (!isset($claims[static::CLAIM_NAME]) || $resourceOwnerTransfer->getFirstName()) {
            return $resourceOwnerTransfer;
        }

        $nameParts = explode(' ', $claims[static::CLAIM_NAME], 2);

        return $resourceOwnerTransfer
            ->setFirstName($nameParts[0])
            ->setLastName($nameParts[1] ?? null);
    }
}
