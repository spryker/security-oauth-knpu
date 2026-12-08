<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Spryker\Zed\Customer\Business\CustomerFacadeInterface;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantUser\Business\MerchantUserFacadeInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Builder\AuthorizationUrlBuilder;
use Spryker\Zed\SecurityOauthKnpu\Business\Builder\AuthorizationUrlBuilderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Creator\AuthorizationRequestCreator;
use Spryker\Zed\SecurityOauthKnpu\Business\Creator\AuthorizationRequestCreatorInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Exchanger\AuthorizationCodeExchanger;
use Spryker\Zed\SecurityOauthKnpu\Business\Exchanger\AuthorizationCodeExchangerInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Filter\ProviderConfigFilter;
use Spryker\Zed\SecurityOauthKnpu\Business\Filter\ProviderConfigFilterInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Mapper\ResourceOwnerMapper;
use Spryker\Zed\SecurityOauthKnpu\Business\Mapper\ResourceOwnerMapperInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Provider\MerchantUserAuthenticationLinkProvider;
use Spryker\Zed\SecurityOauthKnpu\Business\Provider\MerchantUserAuthenticationLinkProviderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Provider\OauthAuthenticationLinkProvider;
use Spryker\Zed\SecurityOauthKnpu\Business\Provider\OauthAuthenticationLinkProviderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\BackendApiProviderConfigReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\CustomerIdentityReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\CustomerIdentityReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\IdentityProviderReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\IdentityProviderReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\IdentityProviderResourceOwnerReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\IdentityProviderResourceOwnerReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\MerchantUserIdentityReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\MerchantUserIdentityReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\OauthMerchantPortalResourceOwnerReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\OauthMerchantPortalResourceOwnerReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\OauthUserResourceOwnerReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\OauthUserResourceOwnerReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\ProviderConfigReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\StorefrontApiProviderConfigReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\UserIdentityReader;
use Spryker\Zed\SecurityOauthKnpu\Business\Reader\UserIdentityReaderInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\CustomerIdentityWriter;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\CustomerIdentityWriterInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\MerchantUserIdentityWriter;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\MerchantUserIdentityWriterInterface;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\UserIdentityWriter;
use Spryker\Zed\SecurityOauthKnpu\Business\Writer\UserIdentityWriterInterface;
use Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuDependencyProvider;
use Spryker\Zed\User\Business\UserFacadeInterface;

/**
 * @method \Spryker\Zed\SecurityOauthKnpu\SecurityOauthKnpuConfig getConfig()
 * @method \Spryker\Zed\SecurityOauthKnpu\Persistence\SecurityOauthKnpuRepositoryInterface getRepository()
 * @method \Spryker\Zed\SecurityOauthKnpu\Persistence\SecurityOauthKnpuEntityManagerInterface getEntityManager()
 */
class SecurityOauthKnpuBusinessFactory extends AbstractBusinessFactory
{
    public function createOauthAuthenticationLinkProvider(): OauthAuthenticationLinkProviderInterface
    {
        return new OauthAuthenticationLinkProvider(
            $this->getConfig(),
        );
    }

    public function getOauthClientRegistry(): ClientRegistry
    {
        return $this->getProvidedDependency(SecurityOauthKnpuDependencyProvider::CLIENT_REGISTRY);
    }

    public function createOauthUserResourceOwnerReader(): OauthUserResourceOwnerReaderInterface
    {
        return new OauthUserResourceOwnerReader(
            $this->getOauthClientRegistry(),
            $this->getConfig(),
        );
    }

    public function createOauthMerchantPortalResourceOwnerReader(): OauthMerchantPortalResourceOwnerReaderInterface
    {
        return new OauthMerchantPortalResourceOwnerReader(
            $this->getOauthClientRegistry(),
            $this->getConfig(),
        );
    }

    public function createCustomerIdentityReader(): CustomerIdentityReaderInterface
    {
        return new CustomerIdentityReader(
            $this->getRepository(),
            $this->getCustomerFacade(),
        );
    }

    public function createCustomerIdentityWriter(): CustomerIdentityWriterInterface
    {
        return new CustomerIdentityWriter(
            $this->getRepository(),
            $this->getEntityManager(),
        );
    }

    public function createUserIdentityReader(): UserIdentityReaderInterface
    {
        return new UserIdentityReader(
            $this->getRepository(),
            $this->getUserFacade(),
        );
    }

    public function createUserIdentityWriter(): UserIdentityWriterInterface
    {
        return new UserIdentityWriter(
            $this->getRepository(),
            $this->getEntityManager(),
        );
    }

    public function getCustomerFacade(): CustomerFacadeInterface
    {
        return $this->getProvidedDependency(SecurityOauthKnpuDependencyProvider::FACADE_CUSTOMER);
    }

    public function createMerchantUserIdentityReader(): MerchantUserIdentityReaderInterface
    {
        return new MerchantUserIdentityReader(
            $this->getRepository(),
            $this->getMerchantUserFacade(),
        );
    }

    public function createMerchantUserIdentityWriter(): MerchantUserIdentityWriterInterface
    {
        return new MerchantUserIdentityWriter(
            $this->getRepository(),
            $this->getEntityManager(),
        );
    }

    public function getUserFacade(): UserFacadeInterface
    {
        return $this->getProvidedDependency(SecurityOauthKnpuDependencyProvider::FACADE_USER);
    }

    public function getMerchantUserFacade(): MerchantUserFacadeInterface
    {
        return $this->getProvidedDependency(SecurityOauthKnpuDependencyProvider::FACADE_MERCHANT_USER);
    }

    public function createMerchantUserAuthenticationLinkProvider(): MerchantUserAuthenticationLinkProviderInterface
    {
        return new MerchantUserAuthenticationLinkProvider(
            $this->getConfig(),
        );
    }

    public function createStorefrontApiResourceOwnerReader(): IdentityProviderResourceOwnerReaderInterface
    {
        return new IdentityProviderResourceOwnerReader(
            $this->createStorefrontApiProviderConfigReader(),
            $this->createAuthorizationCodeExchanger(),
        );
    }

    public function createStorefrontApiProviderConfigReader(): ProviderConfigReaderInterface
    {
        return new StorefrontApiProviderConfigReader(
            $this->getConfig(),
            $this->createProviderConfigFilter(),
        );
    }

    public function createBackendApiIdentityProviderReader(): IdentityProviderReaderInterface
    {
        return new IdentityProviderReader($this->createBackendApiProviderConfigReader());
    }

    public function createBackendApiAuthorizationRequestCreator(): AuthorizationRequestCreatorInterface
    {
        return new AuthorizationRequestCreator(
            $this->createBackendApiProviderConfigReader(),
            $this->createAuthorizationUrlBuilder(),
        );
    }

    public function createBackendApiResourceOwnerReader(): IdentityProviderResourceOwnerReaderInterface
    {
        return new IdentityProviderResourceOwnerReader(
            $this->createBackendApiProviderConfigReader(),
            $this->createAuthorizationCodeExchanger(),
        );
    }

    public function createBackendApiProviderConfigReader(): ProviderConfigReaderInterface
    {
        return new BackendApiProviderConfigReader(
            $this->getConfig(),
            $this->createProviderConfigFilter(),
        );
    }

    public function createProviderConfigFilter(): ProviderConfigFilterInterface
    {
        return new ProviderConfigFilter($this->getOauthClientRegistry());
    }

    public function createAuthorizationCodeExchanger(): AuthorizationCodeExchangerInterface
    {
        return new AuthorizationCodeExchanger(
            $this->getOauthClientRegistry(),
            $this->createResourceOwnerMapper(),
        );
    }

    public function createResourceOwnerMapper(): ResourceOwnerMapperInterface
    {
        return new ResourceOwnerMapper();
    }

    public function createStorefrontApiIdentityProviderReader(): IdentityProviderReaderInterface
    {
        return new IdentityProviderReader($this->createStorefrontApiProviderConfigReader());
    }

    public function createStorefrontApiAuthorizationRequestCreator(): AuthorizationRequestCreatorInterface
    {
        return new AuthorizationRequestCreator(
            $this->createStorefrontApiProviderConfigReader(),
            $this->createAuthorizationUrlBuilder(),
        );
    }

    public function createAuthorizationUrlBuilder(): AuthorizationUrlBuilderInterface
    {
        return new AuthorizationUrlBuilder($this->getOauthClientRegistry());
    }
}
