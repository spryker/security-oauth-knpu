<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\SecurityOauthKnpu\Communication\Plugin\Router;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityOauthKnpu\Business\Provider\MerchantUserAuthenticationLinkProvider;
use Spryker\Zed\SecurityOauthKnpu\Communication\Controller\OauthMerchantUserInitiateController;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Router\OauthKnpuMerchantPortalRouterPlugin;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Communication
 * @group Plugin
 * @group Router
 * @group OauthKnpuMerchantPortalRouterPluginTest
 * Add your own group annotations below this line
 */
class OauthKnpuMerchantPortalRouterPluginTest extends Unit
{
    /**
     * @uses \Spryker\Zed\SecurityOauthKnpu\Business\Provider\OauthAuthenticationLinkProvider::ROUTE_PATH_OAUTH_USER_INITIATE
     */
    protected const string ROUTE_PATH_OAUTH_USER_INITIATE = '/security-oauth-knpu/oauth-user-initiate';

    public function testGetRouterMatchesTheMerchantPortalSsoInitiatePathToItsController(): void
    {
        // Arrange
        $router = (new OauthKnpuMerchantPortalRouterPlugin())->getRouter();

        // Act
        $parameters = $router->match(MerchantUserAuthenticationLinkProvider::ROUTE_PATH_OAUTH_MERCHANT_PORTAL_INITIATE);

        // Assert
        $this->assertSame([OauthMerchantUserInitiateController::class, 'indexAction'], $parameters['_controller']);
    }

    public function testGetRouterDoesNotMatchTheBackOfficeSsoInitiatePath(): void
    {
        // Arrange
        $router = (new OauthKnpuMerchantPortalRouterPlugin())->getRouter();

        // Assert
        $this->expectException(ResourceNotFoundException::class);

        // Act
        $router->match(static::ROUTE_PATH_OAUTH_USER_INITIATE);
    }
}
