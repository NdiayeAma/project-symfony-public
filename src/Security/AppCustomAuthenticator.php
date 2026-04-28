<?php

namespace App\Security;

use App\Service\ReservationClean; // Corrige le nom si nécessaire
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class AppCustomAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    private $reservationClean;

    public function __construct(private UrlGeneratorInterface $urlGenerator,
        ReservationClean $reservationClean,
    ) {

        $this->reservationClean = $reservationClean;

    }

    public function authenticate(Request $request): Passport
    {
        $login = $request->getPayload()->getString('login');

        $request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $login);

        return new Passport(
            new UserBadge($login),
            new PasswordCredentials($request->getPayload()->getString('password')),
            [
                new CsrfTokenBadge('authenticate', $request->getPayload()->getString('_csrf_token')),
                new RememberMeBadge(),
            ]
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Nettoyer les réservations expirées
         $this->reservationClean->SuppReservation();



        // Rediriger vers la cible précédente ou une route par défaut
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        // Redirection par défaut
        return new RedirectResponse($this->urlGenerator->generate('app_rediriger_admin'));
    }

  protected function getLoginUrl(Request $request): string
{
    // Si on est sur /millenium, redirige vers app_login_millenium
    if ($request->getRequestUri() === '/millenium') {
        return $this->urlGenerator->generate('app_login_millenium');
    }

    return $this->urlGenerator->generate(self::LOGIN_ROUTE);
}
}