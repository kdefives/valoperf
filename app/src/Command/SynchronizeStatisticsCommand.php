<?php


namespace App\Command;


use App\Dto\MatchDto;
use App\Dto\ValMatch\MatchlistEntryDto;
use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Service\RiotApiService;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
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
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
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
                // Get match details
                $matchDto = $this->riotApiService->getMatch($matchId);

                // Persist game statistics of player
                $this->addGameStatististic($matchDto, $player);
            }
        }

        return Command::SUCCESS;
    }

    /**
     * @param MatchDto $matchDto
     * @param Player $player
     */
    private function addGameStatististic(MatchDto $matchDto, Player $player)
    {
        //@TODO...
        dd('OK');
    }
}