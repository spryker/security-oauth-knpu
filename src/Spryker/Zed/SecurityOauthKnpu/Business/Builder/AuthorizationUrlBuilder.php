<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\SecurityOauthKnpu\Business\Builder;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\OauthKnpuProviderConfigTransfer;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;

class AuthorizationUrlBuilder implements AuthorizationUrlBuilderInterface
{
    protected const string OPTION_STATE = 'state';

    protected const string OPTION_SCOPE = 'scope';

    protected const string OPTION_REDIRECT_URI = 'redirect_uri';

    protected const string OPTION_CODE_CHALLENGE = 'code_challenge';

    protected const string OPTION_CODE_CHALLENGE_METHOD = 'code_challenge_method';

    protected const string CODE_CHALLENGE_METHOD_S256 = 'S256';

    /**
     * @var int<1, max>
     */
    protected const int STATE_RANDOM_BYTES = 16;

    public function __construct(protected ClientRegistry $clientRegistry)
    {
    }

    public function buildAuthorizationUrl(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        $state = sprintf('%s_%s', $oauthKnpuProviderConfigTransfer->getStatePrefixOrFail(), bin2hex(random_bytes(static::STATE_RANDOM_BYTES)));

        $authorizationUrl = $this->clientRegistry
            ->getClient($oauthKnpuProviderConfigTransfer->getClientNameOrFail())
            ->getOAuth2Provider()
            ->getAuthorizationUrl($this->buildOptions($oauthKnpuProviderConfigTransfer, $identityProviderAuthorizationRequestTransfer, $state));

        return (new IdentityProviderAuthorizationResponseTransfer())
            ->setIsSuccessful(true)
            ->setAuthorizationUrl($authorizationUrl)
            ->setState($state);
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildOptions(
        OauthKnpuProviderConfigTransfer $oauthKnpuProviderConfigTransfer,
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer,
        string $state
    ): array {
        $options = [
            static::OPTION_STATE => $state,
            static::OPTION_REDIRECT_URI => $identityProviderAuthorizationRequestTransfer->getRedirectUriOrFail(),
            static::OPTION_CODE_CHALLENGE => $identityProviderAuthorizationRequestTransfer->getCodeChallengeOrFail(),
            static::OPTION_CODE_CHALLENGE_METHOD => static::CODE_CHALLENGE_METHOD_S256,
        ];

        if ($oauthKnpuProviderConfigTransfer->getScopes() !== []) {
            $options[static::OPTION_SCOPE] = $oauthKnpuProviderConfigTransfer->getScopes();
        }

        return $options;
    }
}
