<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\SecurityOauthKnpu\Communication\Plugin\Application;

use Codeception\Test\Unit;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Spryker\Service\Container\Container;
use Spryker\Service\Container\ContainerDelegator;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Application\OauthKnpuClientRegistryApplicationPlugin;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Communication
 * @group Plugin
 * @group Application
 * @group OauthKnpuClientRegistryApplicationPluginTest
 * Add your own group annotations below this line
 */
class OauthKnpuClientRegistryApplicationPluginTest extends Unit
{
    /**
     * @uses \Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Application\OauthKnpuClientRegistryApplicationPlugin::KNPU_OAUTH_REGISTRY_SERVICE_ID
     */
    protected const string KNPU_OAUTH_REGISTRY_SERVICE_ID = 'knpu.oauth2.registry';

    /**
     * @uses \Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\Application\OauthKnpuApplicationPlugin::SERVICE_OAUTH_CLIENT_REGISTRY
     */
    protected const string SERVICE_OAUTH_CLIENT_REGISTRY = 'oauth.client_registry';

    protected SecurityOauthKnpuCommunicationTester $tester;

    protected function _after(): void
    {
        ContainerDelegator::getInstance()->set(static::KNPU_OAUTH_REGISTRY_SERVICE_ID, null);

        parent::_after();
    }

    public function testGivenTheKnpuRegistryInTheSymfonyContainerWhenProvidingThenTheApplicationServiceIsThatRegistry(): void
    {
        // Arrange
        $clientRegistry = $this->createStub(ClientRegistry::class);
        ContainerDelegator::getInstance()->set(static::KNPU_OAUTH_REGISTRY_SERVICE_ID, $clientRegistry);

        // Act
        $container = (new OauthKnpuClientRegistryApplicationPlugin())->provide(new Container());

        // Assert
        $this->assertSame($clientRegistry, $container->get(static::SERVICE_OAUTH_CLIENT_REGISTRY));
    }
}
