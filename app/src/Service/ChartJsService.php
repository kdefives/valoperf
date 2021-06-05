<?php


namespace App\Service;


use App\Model\AggregatedGameStatistic;
use Doctrine\Common\Collections\Collection;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

/**
 * Class ChartJsService
 * @package App\Service
 */
class ChartJsService
{

    private ChartBuilderInterface $chartBuilder;
    private TranslatorInterface $translator;

    /**
     * ChartJsService constructor.
     * @param ChartBuilderInterface $chartBuilder
     * @param TranslatorInterface $translator
     */
    public function __construct(ChartBuilderInterface $chartBuilder, TranslatorInterface $translator)
    {
        $this->chartBuilder = $chartBuilder;
        $this->translator = $translator;
    }

    /**
     * @param Collection<int, AggregatedGameStatistic> $aggregatedGameStatistics Collection with AggregatedGameStatistic
     * as a value and the grouped by week (ie. 202103) or day (ie. 2021-03-01) for the related AggregatedGameStatistic value.
     * @return Chart Return the chart related to the aggregated game statistics per weeks.
     */
    public function buildGlobalStatsChartPerWeek(Collection $aggregatedGameStatistics): Chart
    {
        // Build labels
        $labels = [];

        foreach ($aggregatedGameStatistics -> getKeys() as $key) {
            $year = substr(strval($key), 0, 4);
            $weekNumber = substr(strval($key), 4);
            $labels[] = $year . ' - ' .
                $this -> translator -> trans('stats.chart.global_stats.label.week') . ' ' . $weekNumber;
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

        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);
        $chart->setData([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => $this->translator->trans('stats.chart.global_stats.label.winrate_percentage'),
                    'borderColor' => 'rgb(75, 192, 192)',
                    'data' => $winRateValues,
                    'fill' => false,
                    'borderDash' => [5, 5],
                ],
                [
                    'label' => $this->translator->trans('stats.chart.global_stats.label.headshot_percentage'),
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => $headshotRateValues,
                    'fill' => false,
                ],
                [
                    'label' => $this->translator->trans('stats.chart.global_stats.label.bodyshot_percentage'),
                    'borderColor' => 'rgb(54, 162, 234)',
                    'data' => $bodyshotRateValues,
                    'fill' => false,
                ],
                [
                    'label' => $this->translator->trans('stats.chart.global_stats.label.legshot_percentage'),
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