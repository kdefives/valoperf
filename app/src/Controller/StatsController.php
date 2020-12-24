<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Form\StatisticsType;
use App\Model\Statistics;
use App\Repository\GameStatisticRepository;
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
     * @return Response
     */
    public function display(Request $request) : Response
    {
        /**
         * @var Statistics $stats
         */
        $stats = new Statistics();

        $form = $this->createForm(StatisticsType::class, $stats);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            // Fill job from data form
            $stats = $form->getData();

            // Calculate player statistics
            //$stats->calculateStat();

            $player = $this->getUser();

            //@TODO: To delete after tests...
            $player = new Player();

            /**
             * @var GameStatisticRepository $gameStatisticRepository
             */
            $gameStatisticRepository = $this->getDoctrine()
                ->getRepository(GameStatistic::class);

            // Get playerStats grouped by agents
            $playerStatsByAgent = $gameStatisticRepository->findAggregatedStatsByPlayer($player, 'playedAgent');
            $playerStats = $gameStatisticRepository->findAggregatedStatsByPlayer($player);


            // Display form
            return $this->render('statistics/display.html.twig', [
                'form' => $form->createView(),
                'statistics' => $stats,
                'playerStatsByAgent' => $playerStatsByAgent,
                'playerStats' => $playerStats
            ]);
        }

        // Display form
        return $this->render('statistics/display.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}