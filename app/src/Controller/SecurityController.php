<?php


namespace App\Controller;


use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Class SecurityController
 * @package App\Controller
 */
class SecurityController extends AbstractController
{
    /**
     * This controller should never be called directly. We should let
     * RSO call this controller after RSO disconnection.
     *
     * @Route("/riot-oauth/disconnect", name="app_riot_disconnect", methods={"GET"})
     * @throws Exception
     */
    public function logout(): void
    {
        // controller can be blank: it will never be executed!
        throw new Exception('Don\'t forget to activate logout in security.yaml');
    }

    /**
     * This controller will redirect the user to RSO for disconnection.
     *
     * @Route("/logout", name="app_logout", methods={"GET"})
     */
    public function disconnectRiotRso(): RedirectResponse
    {
        $riotRsoLogoutUrl = $this->getParameter('riot_rso_url_logout').
            '?client_id='.$this->getParameter('riot_rso_client_id').
            '&post_logout_redirect_uri='.$this->generateUrl(
                'app_riot_disconnect', [], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->redirect($riotRsoLogoutUrl);
    }
}