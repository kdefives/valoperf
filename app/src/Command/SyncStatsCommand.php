<?php


namespace App\Command;


use App\Entity\Player;
use App\Service\RiotApiService;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMException;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;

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

    /**
     * @var LockFactory
     */
    private $lockFactory; // Use lock to ensure this command is never executed in parallel multiple time.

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
        $this->lockFactory = $lockFactory;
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
     * @throws ORMException
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->logger->notice('Command '.$this->getName().' started...');

        // Lock management to ensure this command is executed once a time
        $lock = $this->lockFactory->createLock(self::LOCK_NAME, self::LOCK_TTL);
        if (!$lock->acquire()) {
            $this->logger->warning('Lock name '.self::LOCK_NAME.' cannot be acquire. '.
                'Seems this command already running. This run will be bypassed.');

            return Command::SUCCESS;
        }

        // Try all the logic to ensure to execute the "finally block even if an exception occurs.
        try{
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

            // Get none-newcomer players (means stats already initialized)
            $players = $this->entityManager->getRepository(Player::class)->findBy(
                ['isStatsInitialized' => true]);

            $totalMatchProcessed = 0;
            /**
             * @var Player $player
             */
            // Loop all players to check if statistics have to be synchronized
            foreach ($players as $player) {
                $totalMatchProcessed += $this->syncPlayerMatches($player, $valAgentsMap, $valSeasonsMap);
            }

            // Calculate script execution time
            $endTimeCommand = microtime(true);
            $execution_time = ($endTimeCommand - $this->startTimeCommand);

            $this->logger->notice(
                count($players) . ' player(s) processed - ' .
                $totalMatchProcessed . ' match(es) processed ' .
                'Execution time of script : ' . $execution_time . ' sec'
            );

        } finally {
            // Release the lock everytime
            $lock->release();
        }

        return Command::SUCCESS;
    }
}