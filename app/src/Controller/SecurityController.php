<?php


namespace App\Controller;


use Exception;
use Psr\Log\LoggerInterface;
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

    private LoggerInterface $logger;

    /**
     * SecurityController constructor.
     * @param LoggerInterface $logger
     */
    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }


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
     * @throws Exception
     */
    public function disconnectRiotRso(): RedirectResponse
    {
        $riotRsoUrlLogout = $this->getParameter('riot_rso_url_logout');
        $riotRsoClientId = $this->getParameter('riot_rso_client_id');

        // Ensure these parameters are none-empty string
        if(is_string($riotRsoUrlLogout) && !empty($riotRsoUrlLogout) &&
            is_string($riotRsoClientId) && !empty($riotRsoClientId))
        {
            $riotRsoLogoutUrl = $riotRsoUrlLogout.
                '?client_id='.$riotRsoClientId.
                '&post_logout_redirect_uri='.$this->generateUrl(
                    'app_riot_disconnect', [], UrlGeneratorInterface::ABSOLUTE_URL);

            return $this->redirect($riotRsoLogoutUrl);
        }

        $this->logger->error('Logout RIOT RSO url cannot be determined because '.
            'riot_rso_url_logout:'.strval($riotRsoUrlLogout).' and '.
            'riot_rso_client_id:'.strval($riotRsoClientId));

        throw new Exception('Error during generation of riotRsoLogoutUrl.');
    }
}