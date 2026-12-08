<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Router;

use Spryker\Zed\SecurityOauthKnpu\Business\Provider\MerchantUserAuthenticationLinkProvider;
use Spryker\Zed\SecurityOauthKnpu\Communication\Controller\OauthMerchantUserInitiateController;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;

class OauthKnpuMerchantPortalRouter implements RouterInterface
{
    protected const string ROUTE_NAME_OAUTH_MERCHANT_USER_INITIATE = 'security-oauth-knpu:oauth-merchant-user-initiate';

    protected const string ROUTE_DEFAULT_CONTROLLER = '_controller';

    protected const string CONTROLLER_ACTION_INDEX = 'indexAction';

    protected RequestContext $context;

    public function __construct()
    {
        $this->context = new RequestContext();
    }

    public function setContext(RequestContext $context): void
    {
        $this->context = $context;
    }

    public function getContext(): RequestContext
    {
        return $this->context;
    }

    public function getRouteCollection(): RouteCollection
    {
        $routeCollection = new RouteCollection();
        $routeCollection->add(
            static::ROUTE_NAME_OAUTH_MERCHANT_USER_INITIATE,
            new Route(MerchantUserAuthenticationLinkProvider::ROUTE_PATH_OAUTH_MERCHANT_PORTAL_INITIATE, [
                static::ROUTE_DEFAULT_CONTROLLER => [OauthMerchantUserInitiateController::class, static::CONTROLLER_ACTION_INDEX],
            ]),
        );

        return $routeCollection;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function generate(string $name, array $parameters = [], int $referenceType = self::ABSOLUTE_PATH): string
    {
        return (new UrlGenerator($this->getRouteCollection(), $this->context))->generate($name, $parameters, $referenceType);
    }

    /**
     * @return array<string, mixed>
     */
    public function match(string $pathinfo): array
    {
        return (new UrlMatcher($this->getRouteCollection(), $this->context))->match($pathinfo);
    }
}
