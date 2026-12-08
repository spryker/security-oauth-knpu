<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Exchanger;

use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use InvalidArgumentException;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Provider\ResourceOwnerInterface;
use League\OAuth2\Client\Token\AccessToken;
use Psr\Http\Client\ClientExceptionInterface;
use Spryker\Shared\Log\LoggerTrait;
use Spryker\Zed\SecurityOauthKnpu\Business\Mapper\ResourceOwnerMapperInterface;
use UnexpectedValueException;

class AuthorizationCodeExchanger implements AuthorizationCodeExchangerInterface
{
    use LoggerTrait;

    protected const string GRANT_AUTHORIZATION_CODE = 'authorization_code';

    protected const string OPTION_CODE = 'code';

    protected const string OPTION_CODE_VERIFIER = 'code_verifier';

    protected const string OPTION_REDIRECT_URI = 'redirect_uri';

    protected const string LOG_CONTEXT_EXCEPTION = 'exception';

    protected const string CLAIM_EMAIL_VERIFIED = 'email_verified';

    protected const string CLAIM_VALUE_TRUE = 'true';

    public function __construct(
        protected ClientRegistry $clientRegistry,
        protected ResourceOwnerMapperInterface $resourceOwnerMapper,
    ) {
    }

    public function exchangeAuthorizationCode(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer
    ): ?ResourceOwnerTransfer {
        $clientName = $oauthKnpuProviderConfigTransfer->getClientNameOrFail();
        $oauthProvider = $this->clientRegistry->getClient($clientName)->getOAuth2Provider();

        try {
            $accessToken = $oauthProvider->getAccessToken(static::GRANT_AUTHORIZATION_CODE, [
                static::OPTION_CODE => $resourceOwnerRequestTransfer->getCodeOrFail(),
                static::OPTION_CODE_VERIFIER => $resourceOwnerRequestTransfer->getCodeVerifierOrFail(),
                static::OPTION_REDIRECT_URI => $resourceOwnerRequestTransfer->getRedirectUriOrFail(),
            ]);

            if (!$accessToken instanceof AccessToken) {
                $this->getLogger()->error(sprintf('Identity provider "%s" returned an unsupported access token type.', $clientName));

                return null;
            }

            $resourceOwner = $oauthProvider->getResourceOwner($accessToken);
        } catch (IdentityProviderException $identityProviderException) {
            $this->getLogger()->warning(
                sprintf('Identity provider "%s" rejected the authorization code exchange.', $clientName),
                [static::LOG_CONTEXT_EXCEPTION => $identityProviderException],
            );

            return null;
        } catch (ClientExceptionInterface | UnexpectedValueException | InvalidArgumentException $exception) {
            $this->getLogger()->error(
                sprintf('Identity provider "%s" could not be reached or returned an invalid response.', $clientName),
                [static::LOG_CONTEXT_EXCEPTION => $exception],
            );

            return null;
        }

        if (!$this->hasResourceOwnerId($resourceOwner)) {
            $this->getLogger()->error(sprintf('Identity provider "%s" returned a resource owner without an id.', $clientName));

            return null;
        }

        if ($this->isEmailMarkedNotVerified($resourceOwner)) {
            $this->getLogger()->warning(sprintf('Identity provider "%s" marked the email as not verified.', $clientName));

            return null;
        }

        return $this->resourceOwnerMapper->mapResourceOwnerToResourceOwnerTransfer($resourceOwner, $clientName, new ResourceOwnerTransfer());
    }

    protected function hasResourceOwnerId(ResourceOwnerInterface $resourceOwner): bool
    {
        $resourceOwnerId = $resourceOwner->getId();

        return $resourceOwnerId !== null && (string)$resourceOwnerId !== '';
    }

    protected function isEmailMarkedNotVerified(ResourceOwnerInterface $resourceOwner): bool
    {
        $claims = $resourceOwner->toArray();

        if (!array_key_exists(static::CLAIM_EMAIL_VERIFIED, $claims)) {
            return false;
        }

        return !in_array($claims[static::CLAIM_EMAIL_VERIFIED], [true, static::CLAIM_VALUE_TRUE], true);
    }
}
