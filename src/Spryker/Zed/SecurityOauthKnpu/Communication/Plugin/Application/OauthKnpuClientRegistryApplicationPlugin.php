<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Application;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Spryker\Service\Container\ContainerInterface;
use Spryker\Shared\ApplicationExtension\Dependency\Plugin\ApplicationPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\Business\SecurityOauthKnpuBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 */
class OauthKnpuClientRegistryApplicationPlugin extends AbstractPlugin implements ApplicationPluginInterface
{
    /**
     * @uses \Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Application\OauthKnpuApplicationPlugin::SERVICE_OAUTH_CLIENT_REGISTRY
     */
    protected const string SERVICE_OAUTH_CLIENT_REGISTRY = 'oauth.client_registry';

    protected const string KNPU_OAUTH_REGISTRY_SERVICE_ID = 'knpu.oauth2.registry';

    /**
     * {@inheritDoc}
     * - Provides the KnpU OAuth2 client registry of the Symfony container as the `oauth.client_registry` application service.
     * - Unlike `OauthKnpuApplicationPlugin`, registers no routes; intended for applications without OAuth callbacks, such as the backend gateway.
     *
     * @api
     */
    public function provide(ContainerInterface $container): ContainerInterface
    {
        $container->set(static::SERVICE_OAUTH_CLIENT_REGISTRY, function (): ClientRegistry {
            /** @var \KnpU\OAuth2ClientBundle\Client\ClientRegistry $clientRegistry */
            $clientRegistry = $this->getService(static::KNPU_OAUTH_REGISTRY_SERVICE_ID);

            return $clientRegistry;
        });

        return $container;
    }
}
