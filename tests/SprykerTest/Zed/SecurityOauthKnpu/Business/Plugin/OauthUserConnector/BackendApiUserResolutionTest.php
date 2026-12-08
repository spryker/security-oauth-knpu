<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\OauthUserConnector;

use Codeception\Test\Unit;
use Generated\Shared\DataBuilder\MerchantProfileBuilder;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\MerchantUserCriteriaTransfer;
use Generated\Shared\Transfer\OauthUserResolveRequestTransfer;
use Generated\Shared\Transfer\OauthUserResolveResponseTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuUserIdentityQuery;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\SecurityOauthUser\KnpuOauthUserIdentityPersistencePlugin;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\SecurityOauthUser\KnpuOauthUserIdentityStrategyPlugin;
use Spryker\Zed\SecurityOauthUser\Communication\Plugin\OauthUserConnector\OauthUserResourceOwnerResolverPlugin;
use Spryker\Zed\SecurityOauthUser\SecurityOauthUserDependencyProvider;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Runs the Backend API user resolver of SecurityOauthUser with the KnpU identity plugins, as Pyz wires them.
 *
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Plugin
 * @group OauthUserConnector
 * @group BackendApiUserResolutionTest
 * Add your own group annotations below this line
 */
class BackendApiUserResolutionTest extends Unit
{
    protected const string PROVIDER = 'sso_backend_api_keycloak';

    protected SecurityOauthKnpuBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->setDependency(SecurityOauthUserDependencyProvider::PLUGINS_OAUTH_USER_AUTHENTICATION_STRATEGY, [new KnpuOauthUserIdentityStrategyPlugin()]);
        $this->tester->setDependency(SecurityOauthUserDependencyProvider::PLUGINS_OAUTH_USER_POST_RESOLVE, [new KnpuOauthUserIdentityPersistencePlugin()]);
        $this->tester->setDependency(SecurityOauthUserDependencyProvider::PLUGINS_OAUTH_USER_RESTRICTION, []);
    }

    public function testGivenASecondSignInWithTheSameIdentityWhenResolvingThenTheSameUserIsReturnedAndTheIdentityRowIsReused(): void
    {
        // Arrange
        $userTransfer = $this->tester->haveUser();
        $externalId = $this->createExternalId();
        $this->resolveUser($this->createResourceOwnerTransfer($externalId, $userTransfer->getUsernameOrFail()));

        // Act
        $oauthUserResolveResponseTransfer = $this->resolveUser($this->createResourceOwnerTransfer($externalId, 'changed-address@example.com'));

        // Assert
        $this->assertTrue($oauthUserResolveResponseTransfer->getIsSuccessful());
        $this->assertSame($userTransfer->getIdUser(), $oauthUserResolveResponseTransfer->getUserOrFail()->getIdUser());
        $this->assertSame(1, SpyOauthKnpuUserIdentityQuery::create()->filterByProvider(static::PROVIDER)->filterByExternalId($externalId)->count());
    }

    public function testGivenAnExistingMerchantUserWithAMerchantPortalIdentityWhenResolvingByEmailThenItIsFoundAndAUserIdentityRowIsWritten(): void
    {
        // Arrange
        $userTransfer = $this->tester->haveUser();
        $merchantUserTransfer = $this->tester->haveMerchantUser(
            $this->tester->haveMerchant([MerchantTransfer::MERCHANT_PROFILE => (new MerchantProfileBuilder())->build()->toArray()]),
            $userTransfer,
        );
        $this->tester->haveMerchantUserIdentity(
            $merchantUserTransfer,
            (new ResourceOwnerTransfer())->setProvider('sso_merchant_portal')->setId($this->createExternalId())->setEmail($userTransfer->getUsername()),
        );
        $externalId = $this->createExternalId();

        // Act
        $oauthUserResolveResponseTransfer = $this->resolveUser($this->createResourceOwnerTransfer($externalId, $userTransfer->getUsernameOrFail()));

        // Assert
        $this->assertSame($userTransfer->getIdUser(), $oauthUserResolveResponseTransfer->getUserOrFail()->getIdUser());
        $this->assertSame($userTransfer->getIdUser(), $this->tester->findUserIdentityByProviderAndExternalId(static::PROVIDER, $externalId)?->getFkUser());
    }

    public function testGivenAnIdentityThatMatchesNoUserWhenResolvingThenTheCreatedUserIsNoMerchantUser(): void
    {
        // Arrange
        $email = sprintf('sso-backend-%s@example.com', uniqid());

        // Act
        $oauthUserResolveResponseTransfer = $this->resolveUser($this->createResourceOwnerTransfer($this->createExternalId(), $email));

        // Assert
        $this->assertSame($email, $oauthUserResolveResponseTransfer->getUserOrFail()->getUsername());
        $this->assertNull($this->tester->getLocator()->merchantUser()->facade()->findMerchantUser(
            (new MerchantUserCriteriaTransfer())->setIdUser($oauthUserResolveResponseTransfer->getUserOrFail()->getIdUser()),
        ));
    }

    public function testGivenAResourceOwnerWithoutEmailAndWithoutIdentityWhenResolvingThenNoUserIsResolvedAndNoIdentityIsWritten(): void
    {
        // Arrange
        $externalId = $this->createExternalId();

        // Act
        $oauthUserResolveResponseTransfer = $this->resolveUser($this->createResourceOwnerTransfer($externalId, null));

        // Assert
        $this->assertFalse($oauthUserResolveResponseTransfer->getIsSuccessful());
        $this->assertNull($oauthUserResolveResponseTransfer->getUser());
        $this->assertNull($this->tester->findUserIdentityByProviderAndExternalId(static::PROVIDER, $externalId));
    }

    protected function resolveUser(ResourceOwnerTransfer $resourceOwnerTransfer): OauthUserResolveResponseTransfer
    {
        return (new OauthUserResourceOwnerResolverPlugin())->resolveUser(
            (new OauthUserResolveRequestTransfer())->setResourceOwner($resourceOwnerTransfer),
        );
    }

    protected function createResourceOwnerTransfer(string $externalId, ?string $email): ResourceOwnerTransfer
    {
        return (new ResourceOwnerTransfer())
            ->setProvider(static::PROVIDER)
            ->setId($externalId)
            ->setEmail($email);
    }

    protected function createExternalId(): string
    {
        return sprintf('keycloak-user-%s', uniqid());
    }
}
