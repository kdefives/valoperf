<?php


namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class MainController
 * @package App\Controller
 */
class MainController extends AbstractController
{

    /**
     *
     * @Route("/", name="main.redirect.homepage", methods={"GET"})
     *
     * @return Response
     */
    public function mainRedirectToHome() : Response
    {
        return $this->redirectToRoute('homepage.display');
    }
}