<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu\Business\Filter;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Psr\Log\AbstractLogger;
use Psr\Log\LoggerInterface;
use Spryker\Shared\Log\Config\LoggerConfigInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Filter\ProviderConfigFilter;
use SprykerTest\Zed\SecurityOauthKnpu\SecurityOauthKnpuBusinessTester;
use Stringable;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityOauthKnpu
 * @group Business
 * @group Filter
 * @group ProviderConfigFilterTest
 * Add your own group annotations below this line
 */
class ProviderConfigFilterTest extends Unit
{
    protected const string CONFIGURATION_KEY = 'integrations:federated_authentication:backend_api:providers';

    protected const string OTHER_CONFIGURATION_KEY = 'integrations:federated_authentication:storefront_api:providers';

    protected const string KNPU_CONFIGURATION_FILE = 'config/GlueBackend/packages/knpu_oauth2_client.yaml';

    protected const string CLIENT_NAME = 'sso_backend_api_keycloak';

    protected const string SHARED_CLIENT_NAME = 'sso_shared_keycloak';

    protected const string CLIENT_NAME_WITHOUT_KNPU_CLIENT = 'sso_backend_api_entra';

    protected SecurityOauthKnpuBusinessTester $tester;

    public function testGivenAProviderWithoutAKnpuClientWhenFilteringThenTheGroupAndTheKnpuFileAreLogged(): void
    {
        // Arrange
        $errorMessages = new ArrayObject();
        $providerConfigFilter = $this->createProviderConfigFilter([static::CLIENT_NAME], $errorMessages);

        // Act
        $oauthKnpuProviderConfigTransfers = $providerConfigFilter->filterByKnpuClients(
            static::CONFIGURATION_KEY,
            static::KNPU_CONFIGURATION_FILE,
            $this->createProviderConfigTransfers([static::CLIENT_NAME, static::CLIENT_NAME_WITHOUT_KNPU_CLIENT]),
        );

        // Assert
        $this->assertCount(1, $oauthKnpuProviderConfigTransfers);
        $this->assertCount(1, $errorMessages);
        $this->assertStringContainsString(static::CLIENT_NAME_WITHOUT_KNPU_CLIENT, $errorMessages[0]);
        $this->assertStringContainsString(static::CONFIGURATION_KEY, $errorMessages[0]);
        $this->assertStringContainsString(static::KNPU_CONFIGURATION_FILE, $errorMessages[0]);
    }

    public function testGivenAClientNameInBothApiGroupsWhenFilteringThenBothGroupsAreLogged(): void
    {
        // Arrange
        $errorMessages = new ArrayObject();
        $providerConfigFilter = $this->createProviderConfigFilter([static::CLIENT_NAME, static::SHARED_CLIENT_NAME], $errorMessages);

        // Act
        $oauthKnpuProviderConfigTransfers = $providerConfigFilter->filterByOtherApiGroup(
            static::CONFIGURATION_KEY,
            $this->createProviderConfigTransfers([static::CLIENT_NAME, static::SHARED_CLIENT_NAME]),
            static::OTHER_CONFIGURATION_KEY,
            $this->createProviderConfigTransfers([static::SHARED_CLIENT_NAME]),
        );

        // Assert
        $this->assertSame(static::CLIENT_NAME, $oauthKnpuProviderConfigTransfers[0]->getClientName());
        $this->assertCount(1, $oauthKnpuProviderConfigTransfers);
        $this->assertCount(1, $errorMessages);
        $this->assertStringContainsString(static::SHARED_CLIENT_NAME, $errorMessages[0]);
        $this->assertStringContainsString(static::CONFIGURATION_KEY, $errorMessages[0]);
        $this->assertStringContainsString(static::OTHER_CONFIGURATION_KEY, $errorMessages[0]);
    }

    /**
     * @param list<string> $enabledClientKeys
     * @param \ArrayObject<int, string> $errorMessages
     */
    protected function createProviderConfigFilter(array $enabledClientKeys, ArrayObject $errorMessages): ProviderConfigFilter
    {
        $clientRegistry = $this->tester->createIdentityProviderClientRegistry([], new ArrayObject(), $enabledClientKeys);
        $recordingLogger = $this->createErrorRecordingLogger($errorMessages);

        return new class ($clientRegistry, $recordingLogger) extends ProviderConfigFilter {
            public function __construct(ClientRegistry $clientRegistry, protected LoggerInterface $recordingLogger)
            {
                parent::__construct($clientRegistry);
            }

            protected function getLogger(?LoggerConfigInterface $loggerConfig = null): LoggerInterface
            {
                return $this->recordingLogger;
            }
        };
    }

    /**
     * @param \ArrayObject<int, string> $errorMessages
     */
    protected function createErrorRecordingLogger(ArrayObject $errorMessages): LoggerInterface
    {
        return new class ($errorMessages) extends AbstractLogger {
            /**
             * @param \ArrayObject<int, string> $errorMessages
             */
            public function __construct(protected ArrayObject $errorMessages)
            {
            }

            /**
             * @param mixed $level
             * @param array<mixed> $context
             */
            public function log($level, string|Stringable $message, array $context = []): void
            {
                $this->errorMessages->append((string)$message);
            }
        };
    }

    /**
     * @param list<string> $clientNames
     *
     * @return list<\Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer>
     */
    protected function createProviderConfigTransfers(array $clientNames): array
    {
        return array_map(
            static fn (string $clientName): OauthKnpuProviderConfigTransfer => (new OauthKnpuProviderConfigTransfer())->setClientName($clientName),
            $clientNames,
        );
    }
}
