<?php


namespace App\Command;


use App\Dto\ContentItemDto;
use App\Dto\DamageDto;
use App\Dto\MatchDto;
use App\Dto\PlayerDto;
use App\Dto\PlayerRoundStatsDto;
use App\Dto\RoundResultDto;
use App\Dto\ValMatch\MatchlistEntryDto;
use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Service\RiotApiService;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMException;
use GuzzleHttp\Exception\GuzzleException;
use Monolog\Logger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SynchronizeStatisticsCommand extends Command
{

    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:sync-statistics';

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
     * SynchronizeStatisticsCommand constructor.
     * @param RiotApiService $riotApiService
     * @param EntityManagerInterface $entityManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        RiotApiService $riotApiService,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    )
    {
        parent::__construct();

        $this->riotApiService = $riotApiService;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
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
        ;
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws GuzzleException
     * @throws ORMException
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $totalMatchProcessed = 0;

        // Get Valorant agents
        /**
         * @var Collection<ContentItemDto>
         */
        $valorantAgents = $this->riotApiService->getValorantAgents();

        // Create a MAP of agents for later needs
        $valAgentsMap = [];
        /**
         * @var ContentItemDto $agent
         */
        foreach ($valorantAgents as $agent)
        {
            $valAgentsMap[strtolower($agent->getId())] = $agent->getName();
        }

        // Get all players from database
        $players = $this->entityManager->getRepository(Player::class)->findAll();

        /**
         * @var Player $player
         */
        // Loop all players to check if statistics have to be synchronized
        foreach ($players as $player)
        {
            // Get puuid of player
            $puuid = $this->riotApiService->getPuuid($player->getGameName(), $player->getTagLine());

            // Refresh player PUUID in database if changed
            if($player->getPuuid() !== $puuid)
            {
                $this->logger->warning('Puuid of player '.$player->getGameName().'#'.
                    $player->getTagLine().' has changed from '.$player->getPuuid().
                    ' to '.$puuid
                );
                $player->setPuuid($puuid);

                // Persist data from player in database
                $this->entityManager->persist($player);
                $this->entityManager->flush();
            }

            // Get matchlists of player
            $matchlists = $this->riotApiService->getMatchLists($puuid);

            // Get matchIds from matchlists
            $matchIds = $matchlists->map(function(MatchlistEntryDto $match){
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
            $existingMatchIds = array_map(function(GameStatistic $gameStatistic){
                return $gameStatistic->getMatchId();
            }, $gameStatistics);

            // Get matchId not already in database
            $matchIdsToSynchronize = array_diff($matchIds, $existingMatchIds);

            // Loop all matchIds not already synchronized to get data
            foreach ($matchIdsToSynchronize as $matchId)
            {
                $this->logger->notice('Processing matchId '.$matchId.' ...');

                // Get match details
                $matchDto = $this->riotApiService->getMatch($matchId);
                $totalMatchProcessed++;

                if($matchDto->getMatchInfo()->isCompleted())
                {
                    // Persist game statistics of player
                    $this->addGameStatististicToPlayer($matchDto, $player, $valAgentsMap);
                }
            }
        }

        // Flush / commit in database
        $this->entityManager->flush();

        // Calculate script execution time
        $endTimeCommand = microtime(true);
        $execution_time = ($endTimeCommand - $this->startTimeCommand);

        $this->logger->notice(
            count($players).' player(s) processed - '.
            $totalMatchProcessed. ' match(es) processed '.
            'Execution time of script : '.$execution_time.' sec'
        );

        return Command::SUCCESS;
    }

    /**
     * @param MatchDto $matchDto
     * @param Player $player
     * @param array $valAgentsMap
     * @throws ORMException
     *
     * This function create a GameStatistic from $matchDto info and add it to the $player.
     */
    private function addGameStatististicToPlayer(
        MatchDto $matchDto,
        Player $player,
        array $valAgentsMap)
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

        // Fill statistics
        $gameStatistic->setAssistCounter($playerDto->getStats()->getAssists());
        $gameStatistic->setKillCounter($playerDto->getStats()->getKills());
        $gameStatistic->setDeathCounter($playerDto->getStats()->getDeaths());
        $gameStatistic->setMatchId($matchDto->getMatchInfo()->getMatchId());
        $gameStatistic->setScore($playerDto->getStats()->getScore());
        $gameStatistic->setPlaytimeMillis($playerDto->getStats()->getPlaytimeMillis());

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
    }
}