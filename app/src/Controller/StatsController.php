<?php

namespace App\Controller;

use App\Form\StatisticsType;
use App\Model\Statistics;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 *
 */
class StatsController extends AbstractController
{
    /**
     *
     * @Route("/", name="statistics.display", methods={"GET","POST"})
     *
     * @return Response
     */
    public function display(Request $request) : Response
    {
        $stats = new Statistics();

        $form = $this->createForm(StatisticsType::class, $stats);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            // Display form
            return $this->render('statistics/display.html.twig', [
                'form' => $form->createView(),
            ]);
        }

        // Display form
        return $this->render('statistics/display.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}