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

/**
 * Class NewcomerSyncStatsCommand
 * @package App\Command
 *
 * This class is the Command to synchronize stats for newcomers player. A newcomer is a player
 * for which the stats are not already initialized.
 */
class NewcomerSyncStatsCommand extends AbstractSyncStatsCommand
{
    // The name of the command (the part after "bin/console")
    protected static $defaultName = 'app:newcomer-sync-stats';

    // Use 60m as wait_timeout (default MySQL:480m, used hoster:10sec)
    const MYSQL_WAIT_TIMEOUT = 3600;

    /**
     * NewcomerSyncStatsCommand constructor.
     * @param RiotApiService $riotApiService
     * @param EntityManagerInterface $entityManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        RiotApiService $riotApiService,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger)
    {
        parent::__construct($riotApiService, $entityManager, $logger);
    }

    protected function configure(): void
    {
        $this
            // the short description shown while running "php bin/console list"
            ->setDescription('Synchronize newcomers players statistics from Riot API.')

            // the full command description shown when running the command with
            // the "--help" option
            ->setHelp('Only for newcomers (first stats initialization), this command allows you to synchronize player statistics from Riot API...');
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

        // Change database wait_timeout because due to HTTP rate limiter (for Riot),
        // we could reach the limit of wait_timeout if the value is too low (eg. 10 sec)
        $this->entityManager->getConnection()->executeQuery('SET SESSION wait_timeout = '. self::MYSQL_WAIT_TIMEOUT);
        $this->logger->notice('Database variable wait_time set to '. self::MYSQL_WAIT_TIMEOUT .' for this session');

        // Get "newcomer" players who are not already in processing
        $players = $this->entityManager->getRepository(Player::class)->findBy(
            [
                'isStatsInitialized' => false, //newcomer
                'isStatsInitInProgress' => false //still not processing (batch run every minute)
            ]);
        /**
         * @var Player $player
         */
        // Set players field stats init in progress in database
        foreach ($players as $player)
        {
            $player->setIsStatsInitInProgress(true);
            $this->entityManager->persist($player);
        }
        $this->entityManager->flush();

        try {
            $valAgentsMap = null;
            $valSeasonsMap = null;

            if(count($players) > 0) // Init variable only if player to processed
            {
                // Get Valorant content information
                $valorantContent = $this->riotApiService->getValorantContent(
                    RiotApiService::LOCALE_EN_US
                );

                // Get MAP of agents and seasons for later needs
                $valAgentsMap = $this->getValorantAgents($valorantContent);
                $valSeasonsMap = $this->getSeasons($valorantContent);
            }

            // Total matches processed counter
            $totalMatchProcessed = 0;

            /**
             * @var Player $player
             */
            // Loop all players to check if statistics have to be synchronized
            foreach ($players as $player) {
                $totalMatchProcessed += $this->syncPlayerMatches($player, $valAgentsMap, $valSeasonsMap);

                // Update player infos
                $player->setIsStatsInitialized(true);
                $player->setIsStatsInitInProgress(false);
                $this->entityManager->persist($player);
                $this->entityManager->flush();
            }

        }catch (\Exception $exception){ // Error during syncronization

            $this->logger->error('An exception occurs, players flag isStatsInitInProgress reset to false');

            // Reset stats init in progress flag for all players processed in this run
            foreach ($players as $player)
            {
                $player->setIsStatsInitInProgress(false);
                $this->entityManager->persist($player);
            }
            $this->entityManager->flush();

            throw $exception;
        }

        // Calculate script execution time
        $endTimeCommand = microtime(true);
        $execution_time = ($endTimeCommand - $this->startTimeCommand);

        $this->logger->notice(
            count($players) . ' player(s) processed - ' .
            $totalMatchProcessed . ' match(es) processed ' .
            'Execution time of script : ' . $execution_time . ' sec'
        );

        return Command::SUCCESS;
    }
}