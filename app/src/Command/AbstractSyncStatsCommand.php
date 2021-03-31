<?php


namespace App\Command;


use App\Dto\ContentDto;
use App\Dto\ContentItemDto;
use App\Dto\DamageDto;
use App\Dto\MatchDto;
use App\Dto\PlayerDto;
use App\Dto\PlayerRoundStatsDto;
use App\Dto\RoundResultDto;
use App\Dto\TeamDto;
use App\Dto\ValContent\ActDto;
use App\Dto\ValMatch\MatchlistEntryDto;
use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Service\RiotApiService;
use Doctrine\ORM\EntityManagerInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;

/**
 * Class AbstractSyncStatsCommand
 * @package App\Command
 *
 * This command is an abstract class and should never been called.
 */
class AbstractSyncStatsCommand extends Command
{
    protected static $defaultName = 'app:abstract-sync-stats';

    /**
     * @var RiotApiService $riotApiService
     */
    protected $riotApiService;

    /**
     * @var EntityManagerInterface
     */
    protected $entityManager;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var float|string
     */
    protected $startTimeCommand;

    /**
     * AbstractSyncStatsCommand constructor.
     * @param RiotApiService $riotApiService
     * @param EntityManagerInterface $entityManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        RiotApiService $riotApiService,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger)
    {
        parent::__construct();

        $this->riotApiService = $riotApiService;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
        $this->startTimeCommand = microtime(true);
    }

    protected function configure(): void
    {
        $this
            // the short description shown while running "php bin/console list"
            ->setDescription('This command is an abstract class and should never been called.')

            // the full command description shown when running the command with
            // the "--help" option
            ->setHelp('This command is an abstract class and should never been called.');
    }

    /**
     * @param ContentDto $contentDto Information that will be processed to get agents
     * information.
     * @return array<string, string> Array containing valorant agent names using agentID
     * as key.
     */
    protected function getValorantAgents(ContentDto $contentDto): array
    {
        // Create a MAP of agents for later needs
        $valAgentsMap = [];

        // Get characters info
        $valorantAgents = $contentDto->getCharacters();

        /**
         * @var ContentItemDto $agent
         */
        foreach ($valorantAgents as $agent)
        {
            $valAgentsMap[strtolower($agent->getId())] = $agent->getName();
        }

        return $valAgentsMap;
    }

    /**
     * @param ContentDto $contentDto Information that will be processed to get seasons
     * information.
     * @return array<string, string> Array containing Valorant seasons name (ie. act)
     * using seasonID as key.
     */
    protected function getSeasons(ContentDto $contentDto): array
    {
        // Create a MAP of agents for later needs
        $valSeasonsMap = [];

        // Get characters info
        $acts = $contentDto->getActs();

        /**
         * @var ActDto $act
         */
        foreach ($acts as $act)
        {
            $valSeasonsMap[strtolower($act->getId())] = $act->getName();
        }

        return $valSeasonsMap;
    }

    /**
     * @param MatchDto $matchDto
     * @param Player $player
     * @param array<string, string> $valAgentsMap
     * @param array<string, string> $valSeasonsMap
     *
     * This function create and persist in database a GameStatistic from $matchDto info and
     * add it to the $player.
     */
    protected function addGameStatisticToPlayer(
        MatchDto $matchDto,
        Player $player,
        array $valAgentsMap,
        array $valSeasonsMap): void
    {
        $gameStatistic = new GameStatistic();
        $gameStatistic->setPlayer($player);

        // Filter to get only match info of $player
        $playerDtoCollection = $matchDto->getPlayers()->filter(
            function(PlayerDto $playerDto) use ($player){
                return $playerDto->getPuuid() == $player->getPuuid();
            });

        // Control check
        if($playerDtoCollection->count() != 1)
        {
            $this->logger->error(
                'List of PlayerDto should contain the puuid '.$player->getPuuid().
                ' one time only but found '.$playerDtoCollection->count().' time(s).'
            );
        }
        /**
         * @var PlayerDto $playerDto
         */
        $playerDto = $playerDtoCollection->first();

        // Fill agents played name
        $gameStatistic->setPlayedAgent($valAgentsMap[$playerDto->getCharacterId()]);

        // Fill player ranked
        $gameStatistic->setCompetitiveTier($playerDto->getCompetitiveTier());

        // Fill statistics matchInfo
        $gameStatistic->setGameStartMillis(strval($matchDto->getMatchInfo()->getGameStartMillis()));
        $gameStatistic->setMatchId($matchDto->getMatchInfo()->getMatchId());
        $gameStatistic->setQueueId($matchDto->getMatchInfo()->getQueueId());
        $gameStatistic->setSeason($valSeasonsMap[$matchDto->getMatchInfo()->getSeasonId()]);

        // Fill statistics match player info
        if($playerDto->getStats() !== null){
            $gameStatistic->setAssistCounter($playerDto->getStats()->getAssists());
            $gameStatistic->setKillCounter($playerDto->getStats()->getKills());
            $gameStatistic->setDeathCounter($playerDto->getStats()->getDeaths());
            $gameStatistic->setScore($playerDto->getStats()->getScore());
            $gameStatistic->setPlaytimeMillis(strval($playerDto->getStats()->getPlaytimeMillis()));
        }

        // Check if player won or loose
        $winningTeamDtoCollection = $matchDto->getTeams()->filter(
            function(TeamDto $teamDto){
                return $teamDto->isWon();
            });
        // Control check
        if($winningTeamDtoCollection->count() > 1)
        {
            $this->logger->warning(
                'More than 1 team won the matchId '. $matchDto->getMatchInfo()->getMatchId()
            );
        }

        $gameStatistic->setWon(false); // Init to false
        if($winningTeamDtoCollection->count() > 0)
        {
            /**
             * @var TeamDto $winningTeamDto
             */
            $winningTeamDto = $winningTeamDtoCollection->first();

            if ($playerDto->getTeamId() == $winningTeamDto->getTeamId())
            {
                $gameStatistic->setWon(true);
            }
        }else{
            $this->logger->debug(
                'Equality match detected for match ID '. $matchDto->getMatchInfo()->getMatchId()
            );
        }

        $totalHeadshots = 0;
        $totalBodyshots = 0;
        $totalLegshots = 0;
        // Loop all roundResult to get details stats for the player
        /**
         * @var RoundResultDto $roundResult
         */
        foreach($matchDto->getRoundResults() as $roundResult)
        {
            /**
             * @var PlayerRoundStatsDto $playerRoundStats
             */
            foreach ($roundResult->getPlayerStats() as $playerRoundStats)
            {
                // Get stats only of current player (bypass all other players)
                if($playerRoundStats->getPuuid() == $player->getPuuid())
                {
                    // Loop to all enemy damaged
                    /**
                     * @var DamageDto $damage
                     */
                    foreach ($playerRoundStats->getDamage() as $damage)
                    {
                        $totalHeadshots += $damage->getHeadshots();
                        $totalBodyshots += $damage->getBodyshots();
                        $totalLegshots += $damage->getLegshots();
                    }
                }
            }
        }

        $gameStatistic->setHeadshotCounter($totalHeadshots);
        $gameStatistic->setBodyshotCounter($totalBodyshots);
        $gameStatistic->setLegshotCounter($totalLegshots);

        // Persist data from player in database
        $this->entityManager->persist($gameStatistic);
        $this->entityManager->flush();
    }

    /**
     * @param Player $player
     * @param array<string, string> $valAgentsMap Array map containing valorant agent names
     * using agentID as key and agent name as value.
     * @param array<string, string> $valSeasonsMap Array map containing valorant season
     * names using season ID as key and seasons name as value.
     * @return int Return the number of matches processed
     * @throws GuzzleException
     *
     * This function process and synchronize all matches of $player.
     * The Player current rank is updated at the end.
     */
    protected function syncPlayerMatches(Player $player,
                                         array $valAgentsMap,
                                         array $valSeasonsMap): int
    {
        $matchProcessed = 0;

        // Check and update the active shard region of current player before getting stats
        $this->updatePlayerActiveShardRegion($player);

        if($player->getActiveShardRegion() !== null) // Player have active shard region
        {
            // Get matchlists of player
            $matchlists = $this->riotApiService->getMatchLists($player);

            // Get matchIds from matchlists
            $matchIds = $matchlists->map(function (MatchlistEntryDto $match) {
                return $match->getMatchId();
            })->toArray();

            // Get matchlists already in database
            $gameStatistics = $this->entityManager->getRepository(GameStatistic::class)->findBy(
                array(
                    'player' => $player,
                    'matchId' => $matchIds
                )
            );

            // Create array containing only existingMatchIds from database
            $existingMatchIds = array_map(function (GameStatistic $gameStatistic) {
                return $gameStatistic->getMatchId();
            }, $gameStatistics);

            // Get matchId not already in database
            $matchIdsToSynchronize = array_diff($matchIds, $existingMatchIds);

            // Loop all matchIds not already synchronized to get data
            foreach ($matchIdsToSynchronize as $matchId) {
                $this->logger->notice('Processing matchId ' . $matchId . ' ...');

                // Get match details
                $matchDto = $this->riotApiService->getMatch($matchId, $player);
                $matchProcessed++;

                if ($matchDto->getMatchInfo()->isCompleted()) {
                    // Persist game statistics of player
                    $this->addGameStatisticToPlayer($matchDto, $player, $valAgentsMap, $valSeasonsMap);
                }
            }

            // Update PlayerRank if new gameStats inserted
            if(!empty($matchIdsToSynchronize))
            {
                $this->updatePlayerRank($player);
            }

        }else{
            $this->logger->notice('Active shard region of player '.$player->getPuuid().
                ' is null, no need to check his match history.');
        }

        return $matchProcessed;
    }

    /**
     * This function update the current Player rank by checking gameStatistics.
     *
     * @param Player $player Player used to update the rank.
     */
    private function updatePlayerRank(Player $player): void
    {
        $gameStatsRepository = $this->entityManager->getRepository(GameStatistic::class);

        // Find the most recent competitive game
        $result = $gameStatsRepository->findBy(
            [
                'player' => $player->getId(),
                'queueId' => 'competitive'
            ],
            ['gameStartMillis' => 'DESC'],
            1
        );

        // Update rank only if competitive game found
        if(!empty($result))
        {
            /** @var GameStatistic $mostRecentGameStat */
            $mostRecentGameStat = $result[0];

            $player->setCurrentRank($mostRecentGameStat->getCompetitiveTier());
            $this->entityManager->persist($player);
            $this->entityManager->flush();
        }else{
            $this->logger->debug('No competitive game found for player '.
                $player->getPuuid().
                ' Player rank not updated.');
        }

    }

    /**
     * @param Player $player
     * Get and update $player active shard region from Riot API for the $player. If no active
     * shard region found, then value will be set to null.
     * @throws GuzzleException
     */
    protected function updatePlayerActiveShardRegion(Player $player): void
    {
        $activeShardDto = $this->riotApiService->getActiveShardRegion($player->getPuuid());

        if($activeShardDto !== null) // Active shard region found
        {
            $player->setActiveShardRegion($activeShardDto->getActiveShard());

        }else{ // No active shard region found
            $player->setActiveShardRegion(null);
        }

        $this->entityManager->persist($player);
        $this->entityManager->flush();
    }
}