<?php

namespace App\Controller;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Repository\GameStatisticRepository;
use App\Repository\PlayerRepository;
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
     * @param int $id
     * @return Response
     */
    public function display(int $id): Response
    {
        //Initialize if player doesn't have his public stats
        $playerStatsByAgent = null;
        $playerStatsGlobal = null;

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
            $gameStatisticRepository = $this -> getDoctrine()
                -> getRepository(GameStatistic::class);

            // Get Competitive playerStats grouped by agents since the start of the game
            $playerStatsByAgent = $gameStatisticRepository -> findAggregatedStatsGroupBy(
                $player,
                'playedAgent',
                'Competitive',
                99999999);

            $playerStatsGlobal = $gameStatisticRepository -> findGlobalStats(
                $player,
                'Competitive',
                99999999);
        }

        //Display form
        return $this->render('publicStatistics/display.html.twig', [
            'player' => $player,
            'playerStatsByAgent' => $playerStatsByAgent,
            'playerStatsGlobal' => $playerStatsGlobal
        ]);
    }
}
