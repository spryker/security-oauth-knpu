<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Plugin\OauthBackendApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\IdentityProviderTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Spryker\Zed\SecurityOauthKnpu\Communication\Plugin\OauthBackendApi\KnpuUserIdentityProviderPlugin;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Plugin
 * @group OauthBackendApi
 * @group KnpuUserIdentityProviderPluginTest
 * Add your own group annotations below this line
 */
class KnpuUserIdentityProviderPluginTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_backend_api_keycloak';

    protected const string IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT = 'sso_backend_api_entra';

    protected const string IDENTITY_PROVIDER_OF_BOTH_APIS = 'sso_shared_keycloak';

    protected const string LINK_TEXT = 'Sign in with Keycloak';

    protected const string WEB_REDIRECT_URI = 'https://admin-tool.example.com/auth/callback';

    protected SecurityOauthKnpuBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER)
                ->setStatePrefix('kcb')
                ->setLinkText(static::LINK_TEXT)
                ->setRedirectUris([static::WEB_REDIRECT_URI]),
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setStatePrefix(static::IDENTITY_PROVIDER_WITHOUT_KNPU_CLIENT)
                ->setRedirectUris([static::WEB_REDIRECT_URI]),
            (new OauthKnpuProviderConfigTransfer())
                ->setClientName(static::IDENTITY_PROVIDER_OF_BOTH_APIS)
                ->setStatePrefix(static::IDENTITY_PROVIDER_OF_BOTH_APIS)
                ->setRedirectUris([static::WEB_REDIRECT_URI]),
        ]);
        $this->tester->mockConfigMethod('getGlobalStorefrontApiProviderConfigs', fn (): array => [
            (new OauthKnpuProviderConfigTransfer())->setClientName(static::IDENTITY_PROVIDER_OF_BOTH_APIS),
        ]);

        $this->tester->mockFactoryMethod(
            'getOauthClientRegistry',
            $this->tester->createIdentityProviderClientRegistry([], new ArrayObject(), [static::IDENTITY_PROVIDER, static::IDENTITY_PROVIDER_OF_BOTH_APIS]),
        );
    }

    public function testWhenGettingIdentityProvidersThenOnlyBackendApiProvidersWithAKnpuClientAreReturnedWithTheirSignInData(): void
    {
        // Act
        $identityProviderTransfers = $this->createKnpuUserIdentityProviderPlugin()->getIdentityProviders();

        // Assert
        $this->assertSame([static::IDENTITY_PROVIDER], array_map(
            static fn (IdentityProviderTransfer $identityProviderTransfer): ?string => $identityProviderTransfer->getName(),
            $identityProviderTransfers,
        ));
        $this->assertSame(static::LINK_TEXT, $identityProviderTransfers[0]->getLinkText());
        $this->assertSame([static::WEB_REDIRECT_URI], $identityProviderTransfers[0]->getRedirectUris());
    }

    protected function createKnpuUserIdentityProviderPlugin(): KnpuUserIdentityProviderPlugin
    {
        $knpuUserIdentityProviderPlugin = new KnpuUserIdentityProviderPlugin();
        $knpuUserIdentityProviderPlugin->setBusinessFactory($this->tester->getFactory());

        return $knpuUserIdentityProviderPlugin;
    }
}
