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

    /**
     *
     * @Route("/become-player-requester", name="finder.becomePlayerRequest", methods={"GET"})
     *
     * @return Response
     */
    public function becomePlayerRequesterFinder() : Response
    {
        $this->addFlash(
            'success',
            'GG! You are now a "Player Requester", other players looking for mates will now be able to contact you!'
        );
        return $this->redirectToRoute('finder.display');
    }
}