<?php


namespace App\Service;


use Doctrine\Common\Cache\FilesystemCache;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use Kevinrob\GuzzleCache\CacheMiddleware;
use Kevinrob\GuzzleCache\Storage\DoctrineCacheStorage;
use Kevinrob\GuzzleCache\Strategy\GreedyCacheStrategy;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Class RiotApiService to call API
 * @package App\Service
 */
class RiotApiService
{
    /**
     * @var Client $httpClient
     */
    private $httpClient;

    /**
     * RiotApiService constructor.
     * @param ParameterBagInterface $params
     */
    public function __construct(ParameterBagInterface $params)
    {
        // Create a HandlerStack
        $stack = HandlerStack::create();

        // Add cache middleware to the top of the stack with `push`
        // Greedy caching
        $stack->push(
            new CacheMiddleware(
                new GreedyCacheStrategy(
                    new DoctrineCacheStorage(
                        new FilesystemCache($params->get('cache_path'))
                    ),
                    $params->get('cache_default_lifetime') // the TTL in seconds
                    //new KeyValueHttpHeader(['Authorization']) // Optional - specify the headers that can change the cache key
                )
            ),
            'greedy-cache'
        );

        // Initialize the client with the handler option
        $this->httpClient = new Client([
            'handler' => $stack,
            'headers' => [
                'X-Riot-Token' => $params->get('riot_api_key')
            ],
            'base_uri' => $params->get('riot_api_url'),
        ]);
    }

    /**
     * @return array
     * @throws GuzzleException
     */
    public function getValorantAgents() :array
    {
        try {
            $apiRequest = $this->httpClient->request(
                Request::METHOD_GET,
                '/val/content/v1/contents'
            );


            $content = json_decode((string)$apiRequest->getBody());
            //dd($content);

            return array();

        } catch (GuzzleException $e) {
            throw $e;
        }
    }
}