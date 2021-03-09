<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Form\ShowStatisticsFormType;
use App\Form\Model\ShowStatisticsForm;
use App\Model\AggregatedGameStatistic;
use App\Repository\GameStatisticRepository;
use Doctrine\Common\Collections\Collection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;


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
     * @param ChartBuilderInterface $chartBuilder
     * @return Response
     */
    public function display(Request $request, ChartBuilderInterface $chartBuilder) : Response
    {
        $stats = new ShowStatisticsForm();

        $form = $this->createForm(ShowStatisticsFormType::class, $stats);

        $form->handleRequest($request);

        //Form submitted, let's go display stats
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

            // Build the chart with global stats
            $playerStatsGlobalPerWeek = $gameStatisticRepository->findGlobalStatsPerWeek(
                $player,
                $stats->getQueueId(),
                $stats->getSearchPeriod()
            );
            dd($playerStatsGlobalPerWeek);
            $chart = $this->buildGlobalStatsChart($playerStatsGlobalPerWeek, $chartBuilder);

            // Display form
            return $this->render('statistics/display.html.twig', [
                'form' => $form->createView(),
                'statistics' => $stats,
                'playerStatsByAgent' => $playerStatsByAgent,
                'playerStatsGlobal' => $playerStatsGlobal,
                'chart' => $chart
            ]);
        }

        // Display form
        return $this->render('statistics/display.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @param Collection<AggregatedGameStatistic> $aggregatedGameStatistics
     * @param ChartBuilderInterface $chartBuilder
     * @return Chart Return the chart related to the aggregated game statistics.
     */
    private function buildGlobalStatsChart(Collection $aggregatedGameStatistics,
                                           ChartBuilderInterface $chartBuilder): Chart
    {
        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $chart->setData([
            'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
            'datasets' => [
                [
                    'label' => 'My First dataset',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => [0, 10, 5, 2, 20, 30, 45],
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'yAxes' => [
                    ['ticks' => ['min' => 0, 'max' => 100]],
                ],
            ],
        ]);

        return $chart;
    }
}