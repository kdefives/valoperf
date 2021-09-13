<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Form\ShowStatisticsFormType;
use App\Form\Model\ShowStatisticsForm;
use App\Repository\GameStatisticRepository;
use App\Service\ChartJsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;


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
     * @param ChartJsService $chartJsService
     * @return Response
     */
    public function display(Request $request,
                            ChartJsService $chartJsService,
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

            // Display form with error if one of this date is null
            if($stats->getSearchStartAt() == null || $stats->getSearchEndAt() == null )
            {
                $this->addFlash('error',
                    $translator->trans('flash.message.date_not_specified.error'));

                return $this->render('statistics/display.html.twig', [
                        'form' => $form->createView()
                        ]);
            }
            // Display form with error if start date greater than end date
            elseif($stats->getSearchStartAt() > $stats->getSearchEndAt())
            {
                $this->addFlash('error',
                    $translator->trans('flash.message.invalid_dates.error'));

                return $this->render('statistics/display.html.twig', [
                    'form' => $form->createView()
                    ]);
            }

            // Get playerStats grouped by agents for the selected queue ID
            $playerStatsByAgent = $gameStatisticRepository -> findAggregatedStatsByWeekGroupBy(
                $player,
                'playedAgent',
                $stats -> getQueueId(),
                $stats -> getSearchStartAt(),
                $stats -> getSearchEndAt()
            );

            $playerStatsGlobal = $gameStatisticRepository -> findGlobalStatsByWeek(
                $player,
                $stats -> getQueueId(),
                $stats -> getSearchStartAt(),
                $stats -> getSearchEndAt()
            );

            // Build the chart with global stats
            $playerStatsGlobalPerWeek = $gameStatisticRepository -> findGlobalStatsPerWeek(
                $player,
                $stats -> getQueueId(),
                $stats -> getSearchStartAt(),
                $stats -> getSearchEndAt()
            );

            $chart = $chartJsService -> buildGlobalStatsChartPerWeek($playerStatsGlobalPerWeek);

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
}