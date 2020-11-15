<?php

namespace App\Controller;

use App\Form\StatisticsType;
use App\Model\Statistics;
use App\Service\RiotApiService;
use GuzzleHttp\Exception\GuzzleException;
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
     * @Route("/statistics", name="statistics.display", methods={"GET","POST"})
     *
     * @param Request $request
     * @param RiotApiService $riotApiService
     * @return Response
     * @throws GuzzleException
     */
    public function display(Request $request, RiotApiService $riotApiService) : Response
    {
        $stats = new Statistics();

        $form = $this->createForm(StatisticsType::class, $stats);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            // Get valorant agents from Riot API
            $valorantAgents = "";
            //$valorantAgents = $riotApiService->getValorantAgents();

            // Fill job from data form
            $stats = $form->getData();

            // Calculate player statistics
            //$valorantMatches = $riotApiService->getMatches();
            //dd($valorantMatches);

            $stats->calculateStats();

            // Display form
            return $this->render('statistics/display.html.twig', [
                'form' => $form->createView(),
                'statistics' => $stats,
                'agentsCollection' => $valorantAgents
            ]);
        }

        // Display form
        return $this->render('statistics/display.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}