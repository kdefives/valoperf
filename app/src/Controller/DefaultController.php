<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 *
 */
class DefaultController extends AbstractController
{
    /**
     *
     * @Route("/about", name="about.display", methods={"GET"})
     *
     * @return Response
     */
    public function display() : Response
    {
        return $this->render('about/display.html.twig');
    }

    /**
     *
     * @Route("/privacy-policy", name="privacyPolicy.display", methods={"GET"})
     *
     * @return Response
     */
    public function displayPrivacyPolicy() : Response
    {
        return $this->render('privacyPolicy/display.html.twig');
    }
}