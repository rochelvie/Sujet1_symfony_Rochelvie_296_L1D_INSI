<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;

/**
 * Authentificateur personnalisé pour Symfony Security
 * À compléter selon vos besoins (login, session, JWT, etc.)
 */
class AppAuthenticator extends AbstractAuthenticator
{
    public function supports(Request $request): ?bool
    {
        // À implémenter selon votre mécanisme d'authentification
        return false;
    }

    public function authenticate(Request $request): Passport
    {
        // À implémenter selon votre mécanisme d'authentification
        throw new AuthenticationException('Not implemented');
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new RedirectResponse('/login');
    }
}
