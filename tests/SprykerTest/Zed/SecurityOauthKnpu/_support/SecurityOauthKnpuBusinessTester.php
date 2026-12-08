<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityOauthKnpu;

use ArrayObject;
use Codeception\Actor;
use Codeception\Stub;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\MerchantUserTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Generated\Shared\Transfer\UserTransfer;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use KnpU\OAuth2ClientBundle\Client\OAuth2Client;
use League\OAuth2\Client\Provider\GenericProvider;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuCustomerIdentity;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuCustomerIdentityQuery;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuMerchantUserIdentity;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuMerchantUserIdentityQuery;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuUserIdentity;
use Orm\Zed\SecurityOauthKnpu\Persistence\SpyOauthKnpuUserIdentityQuery;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 *
 * @SuppressWarnings(\SprykerTest\Zed\SecurityOauthKnpu\PHPMD)
 */
class SecurityOauthKnpuBusinessTester extends Actor
{
    use _generated\SecurityOauthKnpuBusinessTesterActions;

    public function haveCustomerIdentity(CustomerTransfer $customerTransfer, ResourceOwnerTransfer $resourceOwnerTransfer): void
    {
        $entity = new SpyOauthKnpuCustomerIdentity();
        $entity->setFkCustomer($customerTransfer->getIdCustomerOrFail());
        $entity->setProvider($resourceOwnerTransfer->getProviderOrFail());
        $entity->setExternalId($resourceOwnerTransfer->getIdOrFail());
        $entity->setEmail($resourceOwnerTransfer->getEmail());
        $entity->save();
    }

    public function haveUserIdentity(UserTransfer $userTransfer, ResourceOwnerTransfer $resourceOwnerTransfer): void
    {
        $entity = new SpyOauthKnpuUserIdentity();
        $entity->setFkUser($userTransfer->getIdUserOrFail());
        $entity->setProvider($resourceOwnerTransfer->getProviderOrFail());
        $entity->setExternalId($resourceOwnerTransfer->getIdOrFail());
        $entity->setEmail($resourceOwnerTransfer->getEmail());
        $entity->save();
    }

    public function haveMerchantUserIdentity(MerchantUserTransfer $merchantUserTransfer, ResourceOwnerTransfer $resourceOwnerTransfer): void
    {
        $entity = new SpyOauthKnpuMerchantUserIdentity();
        $entity->setFkMerchantUser($merchantUserTransfer->getIdMerchantUserOrFail());
        $entity->setProvider($resourceOwnerTransfer->getProviderOrFail());
        $entity->setExternalId($resourceOwnerTransfer->getIdOrFail());
        $entity->setEmail($resourceOwnerTransfer->getEmail());
        $entity->save();
    }

    public function findCustomerIdentityByProviderAndExternalId(string $provider, string $externalId): ?SpyOauthKnpuCustomerIdentity
    {
        return SpyOauthKnpuCustomerIdentityQuery::create()
            ->filterByProvider($provider)
            ->filterByExternalId($externalId)
            ->findOne();
    }

    public function findUserIdentityByProviderAndExternalId(string $provider, string $externalId): ?SpyOauthKnpuUserIdentity
    {
        return SpyOauthKnpuUserIdentityQuery::create()
            ->filterByProvider($provider)
            ->filterByExternalId($externalId)
            ->findOne();
    }

    public function findMerchantUserIdentityByProviderAndExternalId(string $provider, string $externalId): ?SpyOauthKnpuMerchantUserIdentity
    {
        return SpyOauthKnpuMerchantUserIdentityQuery::create()
            ->filterByProvider($provider)
            ->filterByExternalId($externalId)
            ->findOne();
    }

    /**
     * Builds a KnpU client registry whose identity provider answers from the given queue; `$requestHistory` receives every HTTP request sent to it.
     *
     * @param array<\Psr\Http\Message\ResponseInterface|\Throwable> $identityProviderResponses
     * @param \ArrayObject<int, array<string, mixed>> $requestHistory
     * @param list<string> $enabledClientKeys
     */
    public function createIdentityProviderClientRegistry(
        array $identityProviderResponses,
        ArrayObject $requestHistory,
        array $enabledClientKeys
    ): ClientRegistry {
        $handlerStack = HandlerStack::create(new MockHandler($identityProviderResponses));
        $handlerStack->push(Middleware::history($requestHistory));

        $oauthProvider = new GenericProvider([
            'clientId' => 'storefront-api-client',
            'clientSecret' => 'storefront-api-secret',
            'redirectUri' => 'https://default.example.com/callback',
            'urlAuthorize' => 'https://idp.example.com/auth',
            'urlAccessToken' => 'https://idp.example.com/token',
            'urlResourceOwnerDetails' => 'https://idp.example.com/userinfo',
            'responseResourceOwnerId' => 'sub',
            'scopeSeparator' => ' ',
        ], ['httpClient' => new Client(['handler' => $handlerStack])]);

        return Stub::makeEmpty(ClientRegistry::class, [
            'getEnabledClientKeys' => $enabledClientKeys,
            'getClient' => new OAuth2Client($oauthProvider, new RequestStack()),
        ]);
    }

    /**
     * @param array<string, mixed> $resourceOwnerClaims
     *
     * @return list<\GuzzleHttp\Psr7\Response>
     */
    public function createSuccessfulIdentityProviderResponses(array $resourceOwnerClaims): array
    {
        return [
            new Response(200, ['Content-Type' => 'application/json'], (string)json_encode([
                'access_token' => 'identity-provider-access-token',
                'token_type' => 'Bearer',
                'expires_in' => 300,
            ])),
            new Response(200, ['Content-Type' => 'application/json'], (string)json_encode($resourceOwnerClaims)),
        ];
    }
}
