<?php


namespace App\Service;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Model\PlayerCompatible;
use App\Repository\GameStatisticRepository;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Class FinderService
 * @package App\Service
 */
class FinderService
{

    /**
     * This value is used during the relevance calculation in order to analyze game statistics of
     * NUMBER_OF_WEEKS_RELEVANCE_CALCULATION previous weeks.
     */
    const NUMBER_OF_WEEKS_RELEVANCE_CALCULATION = 4;

    private EntityManagerInterface $em;

    /**
     * FinderService constructor.
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * This engine function find Player (player requester) which are compatible (ranks + shard region).
     *
     * NOTE: This function analyzes players ranks/regions. Relevance calculation not done inside this function.
     *
     * @param Player $player Player that will be used as "input" to found other players.
     * @return array<Player> Return an array of Players identified
     * as "playerRequester". Array could be empty if not Player found.
     */
    public function getPlayerRequesterMatchingRankAndShardRegion(Player $player): array
    {
        // No matching can be found because no rank can be compared
        if($player->getCurrentRank() === null)
        {
            return array();
        }

        /** @var PlayerRepository $playerRepository */
        $playerRepository = $this->em->getRepository(Player::class);

        // Get players with ranks and shard region compatibilities
        return $playerRepository->findPlayerRequestersCompatibleRanksAndShardRegion($player);
    }

    /**
     * This function is calculating the relevance value for all $compatiblePlayer relating to the $player.
     *
     * @param Player $player
     * @param array<Player> $compatiblePlayers
     * @return array<PlayerCompatible> Return an array of PlayerCompatible with the calculated relevance value.
     */
    public function getCompatiblePlayersWithRelevanceCalculation(
        Player $player,
        array $compatiblePlayers): array
    {
        /** @var GameStatisticRepository $gameStatisticRepository */
        $gameStatisticRepository = $this->em->getRepository(GameStatistic::class);

        // Calculate current time in milliseconds
        $currentTimestampMillis = intval(microtime(true) * 1000);

        // Get current player game stats from last 4 weeks
        $searchPeriodMillis = FinderService::NUMBER_OF_WEEKS_RELEVANCE_CALCULATION * 7 * 86400000;
        $fromSearchPeriodMillis = $currentTimestampMillis - $searchPeriodMillis;
        $playerGameStatistics = $gameStatisticRepository->findByPlayerIdWithGameStartMillisGreaterThan(
            $player->getId(),
            strval($fromSearchPeriodMillis)
        );

        // Get game stats of all compatiblePlayers from last 4 weeks
        $compatiblePlayersGameStats = $gameStatisticRepository->findByPlayerIdsWithGameStartMillisGreaterThan(
            array_column($compatiblePlayers, 'id'),
            strval($fromSearchPeriodMillis)
        );

        dd(array_column($compatiblePlayers, 'id'));

        //@TODO: loop all game stats to build PlayerCompatible...
        foreach ($compatiblePlayers as $compatiblePlayer)
        {



        }

        //@TODO... return PlayerCompatible with relevance calculated...
        return array();
    }

    /**
     * @param Player $player Player for which we will check if $recommendedPlayerToCheck is really
     * a recommended player for him.
     * @param Player $recommendedPlayerToCheck
     * @return bool Return true if the $recommendedPlayerToCheck is a really a recommended player
     * return by the Finder engine.
     */
    public function isRecommendedPlayerConfirmed(
        Player $player,
        Player $recommendedPlayerToCheck): bool
    {
        $recommendedPlayers = $this->getPlayerRequesterMatchingRankAndShardRegion($player);

        foreach ($recommendedPlayers as $recommendedPlayer)
        {
            // Return true if the player is really recommended for the $player
            if($recommendedPlayer->getId() == $recommendedPlayerToCheck->getId())
            {
                return true;
            }
        }

        return false;
    }
}