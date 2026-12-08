<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\AuthRestApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\AuthRestApi\KnpuCustomerIdentityProviderPlugin;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Plugin
 * @group AuthRestApi
 * @group KnpuCustomerIdentityProviderPluginTest
 * Add your own group annotations below this line
 */
class KnpuCustomerIdentityProviderPluginTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_api_keycloak';

    protected const string IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT = 'sso_api_entra';

    protected const string LINK_TEXT = 'Sign in with Keycloak';

    protected const string WEB_REDIRECT_URI = 'https://shop.example.com/auth/callback';

    protected const string APP_REDIRECT_URI = 'com.example.shop:/oauth2redirect';

    protected SecurityOauthKnpuBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->mockConfigMethod('getStorefrontApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER)
                ->setStatePrefix('kc')
                ->setLinkText(static::LINK_TEXT)
                ->setRedirectUris([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI]),
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setStatePrefix(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setRedirectUris([static::WEB_REDIRECT_URI]),
        ]);

        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => []);

        $this->tester->mockFactoryMethod(
            'getOauthClientRegistry',
            $this->tester->createIdentityProviderClientRegistry([], new ArrayObject(), [static::IDENTITY_PROVIDER]),
        );
    }

    public function testWhenGettingIdentityProvidersThenOnlyProvidersWithAKnpuClientAreReturnedWithTheirSignInData(): void
    {
        // Act
        $identityProviderTransfers = $this->createKnpuCustomerIdentityProviderPlugin()->getIdentityProviders();

        // Assert
        $this->assertCount(1, $identityProviderTransfers);
        $this->assertSame(static::IDENTITY_PROVIDER, $identityProviderTransfers[0]->getName());
        $this->assertSame(static::LINK_TEXT, $identityProviderTransfers[0]->getLinkText());
        $this->assertSame([static::WEB_REDIRECT_URI, static::APP_REDIRECT_URI], $identityProviderTransfers[0]->getRedirectUris());
    }

    protected function createKnpuCustomerIdentityProviderPlugin(): KnpuCustomerIdentityProviderPlugin
    {
        $knpuCustomerIdentityProviderPlugin = new KnpuCustomerIdentityProviderPlugin();
        $knpuCustomerIdentityProviderPlugin->setBusinessFactory($this->tester->getFactory());

        return $knpuCustomerIdentityProviderPlugin;
    }
}
