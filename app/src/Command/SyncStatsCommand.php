<?php


namespace App\Command;


use App\Entity\Player;
use App\Repository\PlayerRepository;
use App\Service\RiotApiService;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\LockInterface;

/**
 * Class SyncStatsCommand
 * @package App\Command
 *
 * This class is the Command to synchronize stats for none-newcomers player. This command
 * process all players to sync their stats, only for player for which stats was already
 * initialized in the past.
 */
class SyncStatsCommand extends AbstractSyncStatsCommand
{
    // The name of the command (the part after "bin/console")
    protected static $defaultName = 'app:sync-stats';

    // Use 60m as wait_timeout (default MySQL:480m, used hoster:10sec)
    const MYSQL_WAIT_TIMEOUT = 3600;

    // Lock TTL used with LockFactory
    const LOCK_TTL = 3600;

    // Lock name used with LockFactory
    const LOCK_NAME = 'sync-stats';

    private LockInterface $lock; // Use lock to ensure this command is never executed in parallel multiple time.


    /**
     * SyncStatsCommand constructor.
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
        parent::__construct($riotApiService, $entityManager, $logger);

        // Create the lock
        $this->lock = $lockFactory->createLock(self::LOCK_NAME, self::LOCK_TTL);
    }

    protected function configure(): void
    {
        $this
            // the short description shown while running "php bin/console list"
            ->setDescription('Synchronize none-newcomer players statistic from Riot API.')

            // the full command description shown when running the command with
            // the "--help" option
            ->setHelp('This command allows you to synchronize player statistics from Riot API. '.
            'Only players with stats already initialized will be processed.');
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws GuzzleException
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->logger->notice('Command '.$this->getName().' started...');

        // Lock management to ensure this command is executed once a time
        if (!$this->lock->acquire())
        {
            $this->logger->warning('Lock name '.self::LOCK_NAME.' cannot be acquire. '.
                'Seems this command already running. This run will be bypassed.');

            return Command::SUCCESS;
        }

        // Try all the logic to ensure to execute the "finally block even if an exception occurs.
        try{
            // Ensure to enable garbage collector
            gc_enable();

            // Disable Doctrine SQL logging for memory optimization
            $this->entityManager->getConfiguration()->setSQLLogger(null);

            // Change database wait_timeout because due to HTTP rate limiter (for Riot),
            // we could reach the limit of wait_timeout if the value is too low (eg. 10 sec)
            $this->entityManager->getConnection()->executeQuery('SET SESSION wait_timeout = '. self::MYSQL_WAIT_TIMEOUT);
            $this->logger->notice('Database variable wait_time set to '. self::MYSQL_WAIT_TIMEOUT .' for this session');

            // Get Valorant content information
            $valorantContent = $this->riotApiService->getValorantContent(
                RiotApiService::LOCALE_EN_US);

            // Get MAP of agents and seasons for later needs
            $valAgentsMap = $this->getValorantAgents($valorantContent);
            $valSeasonsMap = $this->getSeasons($valorantContent);

            $this->processBatches($valAgentsMap, $valSeasonsMap, 20);

        } finally {
            // Release the lock everytime
            $this->lock->release();
        }

        return Command::SUCCESS;
    }

    /**
     * This function execute the program (stats synchronization) per batches to optimize memory
     * performances to try to avoid memory leaks.
     *
     * @param array<string,string> $valAgentsMap Array containing valorant agent names using agentID as key.
     * @param array<string,string> $valSeasonsMap Array containing Valorant seasons name (ie. act) using seasonID
     * as key.
     * @param int $playerToProcessPerBatch Number of Player to process per batch.
     * @throws GuzzleException
     */
    private function processBatches(array $valAgentsMap,
                                    array $valSeasonsMap,
                                    int $playerToProcessPerBatch): void
    {
        $totalMatchProcessed = 0;

        /** @var PlayerRepository $playerRepository */
        $playerRepository = $this->entityManager->getRepository(Player::class);

        // Get the count of player to process
        $totalPlayersToProcess = $playerRepository->getCountTotalPlayersWithStatsInitialized();

        // Calculate number of batch to execute
        $numberOfBatch = intval(ceil($totalPlayersToProcess/$playerToProcessPerBatch));
        $this->logger->notice('Number of batch will be executed: '.$numberOfBatch);

        // This achieves the effect of an "OFFSET" but is significantly faster.
        $minimumId = 0;

        // Loop batch per batch
        for($batch=0; $batch<$numberOfBatch; $batch++)
        {
            // Get none-newcomer players (means stats already initialized)
            $players = $playerRepository->findPlayersWithLimitOffsetForBatchProcessingOrderById(
                $minimumId, $playerToProcessPerBatch);

            // Loop all players to check if statistics have to be synchronized
            foreach ($players as $player)
            {
                //Refresh Lock at every player processing
                $this->lock->refresh();

                $totalMatchProcessed += $this->syncPlayerMatches($player, $valAgentsMap, $valSeasonsMap);

                $memoryUsage = memory_get_usage(true) / 1024 / 1024;
                $this->logger->notice('Player fully processed - Current memory usage: '.$memoryUsage. ' MB');
            }

            // Update minimumId for next batch
            if(!empty($players)) {
                $lastPlayerProcessed = end($players);
                $minimumId = $lastPlayerProcessed->getId() + 1;
            }

            $memoryUsage = memory_get_usage(true) / 1024 / 1024;
            $this->logger->notice('End of batch #'.$batch.' - Current memory usage: '.$memoryUsage. ' MB');

            // Clear memory before next batch
            $this->entityManager->flush();
            $this->entityManager->clear();
            gc_collect_cycles();
            $this->logger->notice('entityManager flush and cleared, garbage collector executed.');
        }

        // Calculate script execution time
        $endTimeCommand = microtime(true);
        $execution_time = ($endTimeCommand - $this->startTimeCommand);

        $this->logger->notice(
            $totalPlayersToProcess . ' player(s) processed - ' .
            $totalMatchProcessed . ' match(es) processed ' .
            'Execution time of script : ' . $execution_time . ' sec'
        );
    }
}