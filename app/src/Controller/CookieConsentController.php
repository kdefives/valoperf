<?php


namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CookieConsentController extends AbstractController
{

    /**
     *
     * @Route(
     *     "/{_locale}/cookie-preferences",
     *     name="cookie.display",
     *     requirements={
     *         "_locale": "%app.supported_locales%",
     *     },
     *     methods={"GET", "POST"},
     *     options={"sitemap" = {"priority" = 0.3, "changefreq" = "monthly" }}
     * )
     *
     * @return Response
     */
    public function display() : Response
    {
        return $this->render('cookie/display.html.twig');
    }
}