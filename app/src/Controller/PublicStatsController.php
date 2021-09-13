<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Repository\GameStatisticRepository;
use App\Repository\PlayerRepository;
use App\Service\ChartJsService;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class PublicStatsController
 * @package App\Controller
 *
 * @Route(
 *     "/{_locale}/public",
 *      requirements={
 *         "_locale": "%app.supported_locales%",
 *     })
 */
class PublicStatsController extends AbstractController
{
    /**
     * @Route("/statistics/{id}", name="public.statistics.display", methods={"GET"})
     * @param int $id Player Id for which stats will be displayed
     * @return Response
     */
    public function display(int $id, ChartJsService $chartJsService): Response
    {
        //Initialize if player doesn't have his public stats
        $playerStatsByAgent = null;
        $playerStatsGlobal = null;
        $chart = null;

        //Get player who shares his stats to check if their statistics are public
        /** @var PlayerRepository $playerRepository */
        $playerRepository = $this->getDoctrine()->getRepository(Player::class);

        $player = $playerRepository->find($id);

        //If player doesn't exist : error 404
        if ($player == null)
        {
            return $this->render('bundles/TwigBundle/Exception/error404.html.twig');
        }

        //If player has his public statistics
        if ($player->getHasPublicStats() == true)
        {
            // Calculate player statistics
            /** @var GameStatisticRepository $gameStatisticRepository */
            $gameStatisticRepository = $this->getDoctrine()
                -> getRepository(GameStatistic::class);

            $startDate = new DateTime('2020-01-01');
            $endDate = new DateTime('now');

            // Get Competitive playerStats grouped by agents since the start of the game
            $playerStatsByAgent = $gameStatisticRepository->findAggregatedStatsByWeekGroupBy(
                $player,
                'playedAgent',
                'Competitive',
                $startDate,
                $endDate
            );

            $playerStatsGlobal = $gameStatisticRepository->findGlobalStatsByWeek(
                $player,
                'Competitive',
                $startDate,
                $endDate);

            // Build the chart with global stats
            $playerStatsGlobalPerWeek = $gameStatisticRepository->findGlobalStatsPerWeek(
                $player,
                'Competitive',
                $startDate,
                $endDate);

            $chart = $chartJsService->buildGlobalStatsChartPerWeek($playerStatsGlobalPerWeek);
        }

        //Display form
        return $this->render('publicStatistics/display.html.twig', [
            'player' => $player,
            'playerStatsByAgent' => $playerStatsByAgent,
            'playerStatsGlobal' => $playerStatsGlobal,
            'chart' => $chart
        ]);
    }
}
