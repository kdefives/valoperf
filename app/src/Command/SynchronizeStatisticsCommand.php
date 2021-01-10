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
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMException;
use GuzzleHttp\Exception\GuzzleException;
use Monolog\Logger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;

class SynchronizeStatisticsCommand extends Command
{

    // The name of the command (the part after "bin/console")
    protected static $defaultName = 'app:sync-statistics';

    // Use 60m as wait_timeout (default MySQL:480m, used hoster:10sec)
    const MYSQL_WAIT_TIMEOUT = 3600;

    // Lock TTL used with LockFactory
    const LOCK_TTL = 3600;

    const FIRST_STATS_INIT_COMMAND_OPTION = 'firstStatsInit';

    /**
     * @var RiotApiService $riotApiService
     */
    private $riotApiService;

    /**
     * @var EntityManager $entityManager
     */
    private $entityManager;

    /**
     * @var Logger
     */
    private $logger;

    /**
     * @var float|string
     */
    private $startTimeCommand;

    /**
     * @var LockFactory
     */
    private $lockFactory;

    /**
     * SynchronizeStatisticsCommand constructor.
     * @param RiotApiService $riotApiService
     * @param EntityManagerInterface $entityManager
     * @param LoggerInterface $logger
     * @param LockFactory $lockFactory
     */
    public function __construct(
        RiotApiService $riotApiService,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory
    )
    {
        parent::__construct();

        $this->riotApiService = $riotApiService;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
        $this->lockFactory = $lockFactory;
        $this->startTimeCommand = microtime(true);
    }

    protected function configure()
    {
        $this
            // the short description shown while running "php bin/console list"
            ->setDescription('Synchronize player statistics from Riot API.')

            // the full command description shown when running the command with
            // the "--help" option
            ->setHelp('This command allows you to synchronize player statistics from Riot API...')

            // Command option to sync stats for newcomer only
            ->addOption(
                self::FIRST_STATS_INIT_COMMAND_OPTION,
                null,
                InputOption::VALUE_NONE,
                'Execute this command only for newcomers (first stats initialization).',
            );
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws GuzzleException
     * @throws ORMException
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        // Lock management to ensure this command is executed once a time
        $lockName = $input->getOption(self::FIRST_STATS_INIT_COMMAND_OPTION) ? 'sync-stats-first-init' : 'sync-stats';
        $lock = $this->lockFactory->createLock($lockName, self::LOCK_TTL);
        if (!$lock->acquire()) {
            $this->logger->warning('Lock name '.$lockName.' cannot be acquire. '.
                'Seems this command already running. This run will be bypassed.');
            return Command::SUCCESS;
        }

        // Display command option value
        if($input->getOption(self::FIRST_STATS_INIT_COMMAND_OPTION))
        {
            $this->logger->notice('FIRST_STATS_INIT_COMMAND_OPTION selected, players with field isStatsInitalized set to false will be processed...');
        }else{
            $this->logger->notice('FIRST_STATS_INIT_COMMAND_OPTION selected, players with field isStatsInitalized set to true will be processed...');
        }

        /*
        Change database wait_timeout because due to HTTP rate limiter (for Riot),
        we could reach the limit of wait_timeout if the value is too low (eg. 10 sec)
        */
        $this->entityManager->getConnection()->executeQuery('SET SESSION wait_timeout = '. self::MYSQL_WAIT_TIMEOUT);
        $this->logger->notice('Database variable wait_time set to '. self::MYSQL_WAIT_TIMEOUT .' for this session');

        $totalMatchProcessed = 0;

        // Get Valorant content information
        $valorantContent = $this->riotApiService->getValorantContent();

        // Get MAP of agents and seasons for later needs
        $valAgentsMap = $this->getValorantAgents($valorantContent);
        $valSeasonsMap = $this->getSeasons($valorantContent);

        // Get players that will be processed depending of command option (newcomer or not)
        $players = $this->entityManager->getRepository(Player::class)->findBy(
            ['isStatsInitialized' => !$input->getOption(self::FIRST_STATS_INIT_COMMAND_OPTION)]);

        /**
         * @var Player $player
         */
        // Loop all players to check if statistics have to be synchronized
        foreach ($players as $player) {
            // Get puuid of player
            $puuid = $this->riotApiService->getPuuid($player->getGameName(), $player->getTagLine());

            // Log if PUUID changed
            if ($player->getPuuid() !== $puuid) {
                $this->logger->warning('Puuid of player ' . $player->getGameName() . '#' .
                    $player->getTagLine() . ' has changed from ' . $player->getPuuid() .
                    ' to ' . $puuid
                );
            }

            // Get matchlists of player
            $matchlists = $this->riotApiService->getMatchLists($puuid);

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
                $matchDto = $this->riotApiService->getMatch($matchId);
                $totalMatchProcessed++;

                if ($matchDto->getMatchInfo()->isCompleted()) {
                    // Persist game statistics of player
                    $this->addGameStatististicToPlayer($matchDto, $player, $valAgentsMap, $valSeasonsMap);
                }
            }

            // Set this player isStatsInitialized to true and set PUUID if changed
            if($input->getOption(self::FIRST_STATS_INIT_COMMAND_OPTION)){
                $player->setPuuid($puuid);
                $player->setIsStatsInitialized(true);

                // Persist data from player in database
                $this->entityManager->persist($player);
                $this->entityManager->flush();
            }
        }

        // Calculate script execution time
        $endTimeCommand = microtime(true);
        $execution_time = ($endTimeCommand - $this->startTimeCommand);

        $this->logger->notice(
            count($players) . ' player(s) processed - ' .
            $totalMatchProcessed . ' match(es) processed ' .
            'Execution time of script : ' . $execution_time . ' sec'
        );

        // Release the lock for next run
        $lock->release();

        return Command::SUCCESS;
    }

    /**
     * @param ContentDto $contentDto Information that will be processed to get agents
     * informations.
     * @return array Array containing valorant agent names using agentID as key.
     */
    private function getValorantAgents(ContentDto $contentDto): array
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
     * @return array Array containing Valorant seasons name (ie. act) using seasonID as key.
     */
    private function getSeasons(ContentDto $contentDto): array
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
     * @param array $valAgentsMap
     * @param array $valSeasonsMap
     * @throws ORMException This function create a GameStatistic from $matchDto info and add it to the $player.
     */
    private function addGameStatististicToPlayer(
        MatchDto $matchDto,
        Player $player,
        array $valAgentsMap,
        array $valSeasonsMap)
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

        // Fill statistics matchInfo
        $gameStatistic->setGameStartMillis($matchDto->getMatchInfo()->getGameStartMillis());
        $gameStatistic->setMatchId($matchDto->getMatchInfo()->getMatchId());
        $gameStatistic->setQueueId($matchDto->getMatchInfo()->getQueueId());
        $gameStatistic->setSeason($valSeasonsMap[$matchDto->getMatchInfo()->getSeasonId()]);

        // Fill statistics match player info
        $gameStatistic->setAssistCounter($playerDto->getStats()->getAssists());
        $gameStatistic->setKillCounter($playerDto->getStats()->getKills());
        $gameStatistic->setDeathCounter($playerDto->getStats()->getDeaths());
        $gameStatistic->setScore($playerDto->getStats()->getScore());
        $gameStatistic->setPlaytimeMillis($playerDto->getStats()->getPlaytimeMillis());

        // Check if player won or loose
        /**
         * @var Collection<TeamDto> $winningTeamDtoCollection
         */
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
        /**
         * @var TeamDto $winningTeamDto
         */
        $gameStatistic->setWon(false); // Init to false
        if($winningTeamDtoCollection->count() > 0)
        {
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
}