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
use Symfony\Contracts\Translation\TranslatorInterface;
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
     * @param TranslatorInterface $translator
     * @return Response
     */
    public function display(Request $request,
                            ChartBuilderInterface $chartBuilder,
                            TranslatorInterface $translator) : Response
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
            $chart = $this->buildGlobalStatsChart($playerStatsGlobalPerWeek, $chartBuilder, $translator);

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
     * @param Collection<int, AggregatedGameStatistic> $aggregatedGameStatistics Collection with AggregatedGameStatistic
     * as a value and the grouped by week (ie. 202103) for the related AggregatedGameStatistic value.
     * @param ChartBuilderInterface $chartBuilder
     * @param TranslatorInterface $translator
     * @return Chart Return the chart related to the aggregated game statistics.
     */
    private function buildGlobalStatsChart(Collection $aggregatedGameStatistics,
                                           ChartBuilderInterface $chartBuilder,
                                           TranslatorInterface $translator): Chart
    {
        // Build labels
        $labels = [];
        foreach ($aggregatedGameStatistics->getKeys() as $key)
        {
            $year = substr(strval($key), 0, 4);
            $weekNumber = substr(strval($key), 4);
            $labels[]= $year. ' - '.
                $translator->trans('stats.chart.global_stats.label.week').' '.$weekNumber;
        }

        // Builds datasets values
        $headshotRateValues = [];
        $bodyshotRateValues = [];
        $legshotRateValues = [];
        $winRateValues = [];
        /** @var AggregatedGameStatistic $aggregatedGameStatistic */
        foreach ($aggregatedGameStatistics as $aggregatedGameStatistic)
        {
            $headshotRateValues[] = $aggregatedGameStatistic->getHeadshotRate() !== null ?
                round($aggregatedGameStatistic->getHeadshotRate(), 2) : null;

            $bodyshotRateValues[] = $aggregatedGameStatistic->getBodyshotRate() !== null ?
                round($aggregatedGameStatistic->getBodyshotRate(), 2) : null;

            $legshotRateValues[] = $aggregatedGameStatistic->getLegshotRate() !== null ?
                round($aggregatedGameStatistic->getLegshotRate(), 2) : null;

            $winRateValues[] = $aggregatedGameStatistic->getWinRate() !== null ?
                round($aggregatedGameStatistic->getWinRate(), 2) : null;
        }

        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $chart->setData([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => $translator->trans('stats.chart.global_stats.label.winrate_percentage'),
                    'borderColor' => 'rgb(75, 192, 192)',
                    'data' => $winRateValues,
                    'fill' => false,
                    'borderDash' => [5, 5],
                ],
                [
                    'label' => $translator->trans('stats.chart.global_stats.label.headshot_percentage'),
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => $headshotRateValues,
                    'fill' => false,
                ],
                [
                    'label' => $translator->trans('stats.chart.global_stats.label.bodyshot_percentage'),
                    'borderColor' => 'rgb(54, 162, 234)',
                    'data' => $bodyshotRateValues,
                    'fill' => false,
                ],
                [
                    'label' => $translator->trans('stats.chart.global_stats.label.legshot_percentage'),
                    'borderColor' => 'rgb(255, 205, 86)',
                    'data' => $legshotRateValues,
                    'fill' => false,
                ],
            ]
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