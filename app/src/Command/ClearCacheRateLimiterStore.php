<?php


namespace App\Command;


use App\Store\RateLimiterStore;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Class ClearCacheRateLimiterStore
 * @package App\Command
 */
class ClearCacheRateLimiterStore extends Command
{

    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:clear-cache-rate-limiter-store';

    /**
     * @var RateLimiterStore
     */
    private $rateLimiterStorePerMinute;

    /**
     * @var RateLimiterStore
     */
    private $rateLimiterStorePerSecond;

    /**
     * @var float|string
     */
    private $startTimeCommand;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * ClearCacheRateLimiterStore constructor.
     * @param RateLimiterStore $rateLimiterStorePerMinute
     * @param RateLimiterStore $rateLimiterStorePerSecond
     * @param LoggerInterface $logger
     */
    public function __construct(
        RateLimiterStore $rateLimiterStorePerMinute,
        RateLimiterStore $rateLimiterStorePerSecond,
        LoggerInterface $logger)
    {
        parent::__construct();

        $this->rateLimiterStorePerMinute = $rateLimiterStorePerMinute;
        $this->rateLimiterStorePerSecond = $rateLimiterStorePerSecond;
        $this->logger = $logger;
        $this->startTimeCommand = microtime(true);
    }

    protected function configure(): void
    {
        $this
            // the short description shown while running "php bin/console list"
            ->setDescription('Clear the cache of RateLimiterStores (perMinute and perSecond) used by GuzzleRateLimiterMiddleware.')

            // the full command description shown when running the command with
            // the "--help" option
            ->setHelp('This command allows you to clear the cache of RateLimiterStores (perMinute and perSecond) used by GuzzleRateLimiterMiddleware.')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        // Clear the rateLimiterStore caches (PerMinute and PerSecond)
        $this->rateLimiterStorePerMinute->clear();
        $this->rateLimiterStorePerSecond->clear();

        // Calculate script execution time
        $endTimeCommand = microtime(true);
        $execution_time = ($endTimeCommand - $this->startTimeCommand);

        $this->logger->notice(
            'RateLimiterStorePerSecond and RateLimiterStorePerMinute caches has been cleared in : '.$execution_time.' sec'
        );

        return Command::SUCCESS;
    }
}