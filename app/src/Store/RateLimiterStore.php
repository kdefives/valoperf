<?php


namespace App\Store;


use Psr\Cache\InvalidArgumentException;
use Spatie\GuzzleRateLimiterMiddleware\Store;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Cache\CacheItem;
use Symfony\Contracts\Cache\ItemInterface;
use Throwable;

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

    /**
     * @return array
     * @throws InvalidArgumentException&Throwable
     * @throws Throwable
     */
    public function get(): array
    {
        return $this->cache->get($this->itemKey, function (ItemInterface $item) {
            return [];
        });
    }

    /**
     * @param int $timestamp
     * @param int $limit
     * @throws InvalidArgumentException&Throwable
     */
    public function push(int $timestamp, int $limit)
    {
        /**
         * @var CacheItem $cacheItem
         */
        $cacheItem = $this->cache->getItem($this->itemKey);
        $cacheItem->set(array_merge($this->get(), [$timestamp]));
        $this->cache->save($cacheItem);
    }

    /**
     * Clear all cache used by RateLimiterStore
     */
    public function clear()
    {
        $this->cache->clear();
    }
}