<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Form\ShowStatisticsFormType;
use App\Form\Model\ShowStatisticsForm;
use App\Repository\GameStatisticRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Class StatsController
 * @package App\Controller
 *
 * @Route(
 *     "/{_locale}/statistics",
 *      requirements={
 *         "_locale": "%app.supported_locales%",
 *     })
 */
class StatsController extends AbstractController
{
    /**
     *
     * @Route("/", name="statistics.display", methods={"GET","POST"})
     *
     * @param Request $request
     * @return Response
     */
    public function display(Request $request) : Response
    {
        $stats = new ShowStatisticsForm();

        $form = $this->createForm(ShowStatisticsFormType::class, $stats);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            // Fill job from data form
            $stats = $form->getData();

            // Calculate player statistics
            /** @var Player $player */
            $player = $this->getUser();

            /** @var GameStatisticRepository $gameStatisticRepository */
            $gameStatisticRepository = $this->getDoctrine()
                ->getRepository(GameStatistic::class);

            // Get playerStats grouped by agents for the selected queue ID
            $playerStatsByAgent = $gameStatisticRepository->findAggregatedStatsGroupBy(
                $player,
                'playedAgent',
                $stats->getQueueId(),
                $stats->getSearchPeriod());

            $playerStatsGlobal = $gameStatisticRepository->findGlobalStats(
                $player,
                $stats->getQueueId(),
                $stats->getSearchPeriod());

            // Display form
            return $this->render('statistics/display.html.twig', [
                'form' => $form->createView(),
                'statistics' => $stats,
                'playerStatsByAgent' => $playerStatsByAgent,
                'playerStatsGlobal' => $playerStatsGlobal
            ]);
        }

        // Display form
        return $this->render('statistics/display.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}