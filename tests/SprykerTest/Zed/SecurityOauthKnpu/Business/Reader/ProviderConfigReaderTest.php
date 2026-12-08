<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Reader;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Reader
 * @group ProviderConfigReaderTest
 * Add your own group annotations below this line
 */
class ProviderConfigReaderTest extends Unit
{
    protected const string STOREFRONT_API_CLIENT_NAME = 'sso_api_keycloak';

    protected const string BACKEND_API_CLIENT_NAME = 'sso_backend_api_keycloak';

    protected const string SHARED_CLIENT_NAME = 'sso_shared_keycloak';

    protected const string CLIENT_NAME_WITHOUT_KNPU_CLIENT = 'sso_backend_api_entra';

    protected SecurityOauthKnpuBusinessTester $tester;

    public function testWhenReadingStorefrontApiProviderConfigsThenTheStorefrontApiProvidersAreReturned(): void
    {
        // Arrange
        $this->arrangeStorefrontApiProviders([static::STOREFRONT_API_CLIENT_NAME]);
        $this->arrangeBackendApiProviders([static::BACKEND_API_CLIENT_NAME]);
        $this->arrangeKnpuClients([static::STOREFRONT_API_CLIENT_NAME, static::BACKEND_API_CLIENT_NAME]);

        // Act
        $oauthKnpuProviderConfigTransfers = $this->tester->getFactory()->createStorefrontApiProviderConfigReader()->getProviderConfigs();

        // Assert
        $this->assertSame([static::STOREFRONT_API_CLIENT_NAME], $this->getClientNames($oauthKnpuProviderConfigTransfers));
    }

    public function testGivenAClientNameThatIsAlsoInTheBackendApiGroupWhenReadingStorefrontApiProviderConfigsThenTheProviderIsRejected(): void
    {
        // Arrange
        $this->arrangeStorefrontApiProviders([static::STOREFRONT_API_CLIENT_NAME, static::SHARED_CLIENT_NAME]);
        $this->arrangeBackendApiProviders([static::SHARED_CLIENT_NAME]);
        $this->arrangeKnpuClients([static::STOREFRONT_API_CLIENT_NAME, static::SHARED_CLIENT_NAME]);

        // Act
        $storefrontApiProviderConfigReader = $this->tester->getFactory()->createStorefrontApiProviderConfigReader();

        // Assert
        $this->assertSame([static::STOREFRONT_API_CLIENT_NAME], $this->getClientNames($storefrontApiProviderConfigReader->getProviderConfigs()));
        $this->assertNull($storefrontApiProviderConfigReader->findProviderConfig(static::SHARED_CLIENT_NAME));
    }

    public function testWhenReadingBackendApiProviderConfigsThenTheGlobalProvidersAreReturnedWithoutAStore(): void
    {
        // Arrange
        $this->arrangeGlobalStorefrontApiProviders([static::STOREFRONT_API_CLIENT_NAME]);
        $this->arrangeBackendApiProviders([static::BACKEND_API_CLIENT_NAME]);
        $this->arrangeKnpuClients([static::BACKEND_API_CLIENT_NAME]);

        // Act
        $backendApiProviderConfigReader = $this->tester->getFactory()->createBackendApiProviderConfigReader();

        // Assert
        $this->assertSame([static::BACKEND_API_CLIENT_NAME], $this->getClientNames($backendApiProviderConfigReader->getProviderConfigs()));
        $this->assertSame(static::BACKEND_API_CLIENT_NAME, $backendApiProviderConfigReader->findProviderConfig(static::BACKEND_API_CLIENT_NAME)?->getClientName());
    }

    public function testGivenAClientNameThatIsAlsoInTheGlobalStorefrontApiGroupWhenReadingBackendApiProviderConfigsThenTheProviderIsRejected(): void
    {
        // Arrange
        $this->arrangeGlobalStorefrontApiProviders([static::SHARED_CLIENT_NAME]);
        $this->arrangeBackendApiProviders([static::BACKEND_API_CLIENT_NAME, static::SHARED_CLIENT_NAME]);
        $this->arrangeKnpuClients([static::BACKEND_API_CLIENT_NAME, static::SHARED_CLIENT_NAME]);

        // Act
        $backendApiProviderConfigReader = $this->tester->getFactory()->createBackendApiProviderConfigReader();

        // Assert
        $this->assertSame([static::BACKEND_API_CLIENT_NAME], $this->getClientNames($backendApiProviderConfigReader->getProviderConfigs()));
        $this->assertNull($backendApiProviderConfigReader->findProviderConfig(static::SHARED_CLIENT_NAME));
    }

    /**
     * A name in the `storefront_api` value of one store only is rejected by the Storefront API reader of that store,
     * so the Backend API, which reads the global value, keeps it.
     */
    public function testGivenAClientNameThatIsNotInTheGlobalStorefrontApiGroupWhenReadingBackendApiProviderConfigsThenTheProviderIsKept(): void
    {
        // Arrange
        $this->arrangeGlobalStorefrontApiProviders([]);
        $this->arrangeBackendApiProviders([static::SHARED_CLIENT_NAME]);
        $this->arrangeKnpuClients([static::SHARED_CLIENT_NAME]);

        // Act
        $oauthKnpuProviderConfigTransfers = $this->tester->getFactory()->createBackendApiProviderConfigReader()->getProviderConfigs();

        // Assert
        $this->assertSame([static::SHARED_CLIENT_NAME], $this->getClientNames($oauthKnpuProviderConfigTransfers));
    }

    public function testGivenAProviderWithoutAKnpuClientWhenReadingBackendApiProviderConfigsThenTheProviderIsSkipped(): void
    {
        // Arrange
        $this->arrangeGlobalStorefrontApiProviders([]);
        $this->arrangeBackendApiProviders([static::BACKEND_API_CLIENT_NAME, static::CLIENT_NAME_WITHOUT_KNPU_CLIENT]);
        $this->arrangeKnpuClients([static::BACKEND_API_CLIENT_NAME]);

        // Act
        $oauthKnpuProviderConfigTransfers = $this->tester->getFactory()->createBackendApiProviderConfigReader()->getProviderConfigs();

        // Assert
        $this->assertSame([static::BACKEND_API_CLIENT_NAME], $this->getClientNames($oauthKnpuProviderConfigTransfers));
    }

    /**
     * @param list<string> $clientNames
     */
    protected function arrangeStorefrontApiProviders(array $clientNames): void
    {
        $this->tester->mockConfigMethod('getStorefrontApiProviderConfigs', fn (): array => $this->createProviderConfigTransfers($clientNames));
    }

    /**
     * @param list<string> $clientNames
     */
    protected function arrangeGlobalStorefrontApiProviders(array $clientNames): void
    {
        $this->tester->mockConfigMethod('getGlobalStorefrontApiProviderConfigs', fn (): array => $this->createProviderConfigTransfers($clientNames));
    }

    /**
     * @param list<string> $clientNames
     */
    protected function arrangeBackendApiProviders(array $clientNames): void
    {
        $this->tester->mockConfigMethod('getBackendApiProviderConfigs', fn (): array => $this->createProviderConfigTransfers($clientNames));
    }

    /**
     * @param list<string> $enabledClientKeys
     */
    protected function arrangeKnpuClients(array $enabledClientKeys): void
    {
        $this->tester->mockFactoryMethod(
            'getOauthClientRegistry',
            $this->tester->createIdentityProviderClientRegistry([], new ArrayObject(), $enabledClientKeys),
        );
    }

    /**
     * @param list<string> $clientNames
     *
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    protected function createProviderConfigTransfers(array $clientNames): array
    {
        return array_map(
            static fn (string $clientName): OauthKnpuProviderConfigTransfer => (new OauthKnpuProviderConfigTransfer())
                ->setClientName($clientName)
                ->setStatePrefix($clientName),
            $clientNames,
        );
    }

    /**
     * @param array<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer> $oauthKnpuProviderConfigTransfers
     *
     * @return list<string>
     */
    protected function getClientNames(array $oauthKnpuProviderConfigTransfers): array
    {
        return array_values(array_map(
            static fn (OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer): string => $oauthKnpuProviderConfigTransfer->getClientNameOrFail(),
            $oauthKnpuProviderConfigTransfers,
        ));
    }
}
