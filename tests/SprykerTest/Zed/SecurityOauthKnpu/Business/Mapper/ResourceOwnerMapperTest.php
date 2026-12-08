<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Mapper;

use Codeception\Attribute\DataProvider;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use League\OAuth2\Client\Provider\GenericResourceOwner;
use Spryker\Zed\SecurityOauthKnpu\Business\Mapper\ResourceOwnerMapper;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Mapper
 * @group ResourceOwnerMapperTest
 * Add your own group annotations below this line
 */
class ResourceOwnerMapperTest extends Unit
{
    protected const string PROVIDER = 'sso_api_keycloak';

    protected const string EXTERNAL_ID = 'keycloak-user-1';

    /**
     * The email links an identity to an existing customer, so the claim order decides which account is used.
     *
     * @return array<string, array{array<string, string>, string|null}>
     */
    public static function emailClaimDataProvider(): array
    {
        return [
            'email wins over mail' => [['email' => 'email@example.com', 'mail' => 'mail@example.com'], 'email@example.com'],
            'mail as the fallback' => [['mail' => 'mail@example.com', 'preferred_username' => 'user@example.com'], 'mail@example.com'],
            'preferred_username is never the email, because the user can change it' => [['preferred_username' => 'user@example.com'], null],
            'no email claim' => [[], null],
        ];
    }

    /**
     * @param array<string, string> $emailClaims
     */
    #[DataProvider('emailClaimDataProvider')]
    public function testGivenEmailClaimsWhenMappingThenTheEmailFollowsTheClaimOrder(array $emailClaims, ?string $expectedEmail): void
    {
        // Act
        $resourceOwnerTransfer = $this->mapClaims(array_merge(['sub' => static::EXTERNAL_ID], $emailClaims));

        // Assert
        $this->assertSame($expectedEmail, $resourceOwnerTransfer->getEmail());
        $this->assertSame(static::EXTERNAL_ID, $resourceOwnerTransfer->getId());
        $this->assertSame(static::PROVIDER, $resourceOwnerTransfer->getProvider());
    }

    public function testGivenEmailClaimWithSurroundingWhitespaceWhenMappingThenTheEmailIsTrimmed(): void
    {
        // Act
        $resourceOwnerTransfer = $this->mapClaims(['sub' => static::EXTERNAL_ID, 'email' => " email@example.com\n"]);

        // Assert
        $this->assertSame('email@example.com', $resourceOwnerTransfer->getEmail());
    }

    public function testGivenGivenAndFamilyNameClaimsWhenMappingThenTheyAreUsedOverTheFullName(): void
    {
        // Act
        $resourceOwnerTransfer = $this->mapClaims([
            'sub' => static::EXTERNAL_ID,
            'given_name' => 'Sonia',
            'family_name' => 'Wagner',
            'name' => 'Someone Else',
        ]);

        // Assert
        $this->assertSame('Sonia', $resourceOwnerTransfer->getFirstName());
        $this->assertSame('Wagner', $resourceOwnerTransfer->getLastName());
    }

    public function testGivenOnlyAFullNameClaimWhenMappingThenItIsSplitAtTheFirstSpace(): void
    {
        // Act
        $resourceOwnerTransfer = $this->mapClaims(['sub' => static::EXTERNAL_ID, 'name' => 'Sonia Maria Wagner']);

        // Assert
        $this->assertSame('Sonia', $resourceOwnerTransfer->getFirstName());
        $this->assertSame('Maria Wagner', $resourceOwnerTransfer->getLastName());
    }

    /**
     * @param array<string, string> $claims
     */
    protected function mapClaims(array $claims): ResourceOwnerTransfer
    {
        return (new ResourceOwnerMapper())->mapResourceOwnerToResourceOwnerTransfer(
            new GenericResourceOwner($claims, 'sub'),
            static::PROVIDER,
            new ResourceOwnerTransfer(),
        );
    }
}
