<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Router;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\RouterExtension\Dependency\Plugin\RouterPluginInterface;
use Symfony\Component\Routing\RouterInterface;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Communication\SecurityOauthKnpuCommunicationFactory getFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuFacadeInterface getFacade()
 */
class OauthKnpuMerchantPortalRouterPlugin extends AbstractPlugin implements RouterPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns a router that matches only the Merchant Portal SSO initiate route `/security-oauth-knpu/oauth-merchant-user-initiate`.
     * - The Merchant Portal router does not load the controllers of this module, so the Merchant Portal router plugins must include this plugin.
     *
     * @api
     */
    public function getRouter(): RouterInterface
    {
        return $this->getFactory()->createOauthKnpuMerchantPortalRouter();
    }
}
