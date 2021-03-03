<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Class DefaultController
 * @package App\Controller
 *
 * @Route(
 *     "/{_locale}",
 *     requirements={
 *         "_locale": "%app.supported_locales%",
 *     })
 */
class DefaultController extends AbstractController
{
    /**
     *
     * @Route("/about",
     *     name="about.display",
     *     methods={"GET"},
     *     options={"sitemap" = {"priority" = 0.5, "changefreq" = "weekly" }}
     * )
     *
     * @return Response
     */
    public function display() : Response
    {
        return $this->render('about/display.html.twig');
    }

    /**
     *
     * @Route("/privacy-policy",
     *     name="privacyPolicy.display",
     *     methods={"GET"},
     *     options={"sitemap" = {"priority" = 0.5, "changefreq" = "weekly" }}
     * )
     *
     * @return Response
     */
    public function displayPrivacyPolicy() : Response
    {
        return $this->render('privacyPolicy/display.html.twig');
    }

    /**
     *
     * @Route("/",
     *     name="homepage.display",
     *     methods={"GET"},
     *     options={"sitemap" = {"priority" = 1, "changefreq" = "weekly" }}
     * )
     *
     * @return Response
     */
    public function displayHomepage() : Response
    {
        return $this->render('home/display.html.twig');
    }
}