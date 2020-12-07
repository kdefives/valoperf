<?php


namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class FinderController
 * @package App\Controller
 */
class FinderController extends AbstractController
{

    /**
     *
     * @Route("/mate-finder", name="finder.display", methods={"GET"})
     *
     * @return Response
     */
    public function displayFinder() : Response
    {
        return $this->render('finder/display.html.twig');
    }
}