<?php


namespace App\Store;


use Psr\Cache\InvalidArgumentException;
use Spatie\GuzzleRateLimiterMiddleware\Store;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Cache\CacheItem;
use Symfony\Contracts\Cache\ItemInterface;

class RateLimiterStore implements Store
{

    /**
     * @var FilesystemAdapter $cache
     */
    private $cache;

    /**
     * @var string $itemKey
     */
    private $itemKey;

    /**
     * RateLimiterStore constructor.
     * @param FilesystemAdapter $cache
     * @param string $itemKey
     */
    public function __construct(FilesystemAdapter $cache, string $itemKey)
    {
        $this->cache = $cache;
        $this->itemKey = $itemKey;
    }

    public function get(): array
    {
        try {
            return $this->cache->get($this->itemKey, function (ItemInterface $item) {
                return [];
            });

        } catch (InvalidArgumentException $e) {
        }
    }

    public function push(int $timestamp, int $limit)
    {
        try {
            /**
             * @var CacheItem $cacheItem
             */
            $cacheItem = $this->cache->getItem($this->itemKey);
            $cacheItem->set(array_merge($this->get(), [$timestamp]));
            $this->cache->save($cacheItem);

        } catch (InvalidArgumentException $e) {
        }
    }

    /**
     * Clear all cache used by RateLimiterStore
     */
    public function clear()
    {
        $this->cache->clear();
    }
}