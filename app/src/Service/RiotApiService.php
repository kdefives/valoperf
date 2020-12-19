<?php


namespace App\Service;


use App\Dto\ContentDto;
use App\Dto\MatchDto;
use Doctrine\Common\Cache\FilesystemCache;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use Kevinrob\GuzzleCache\CacheMiddleware;
use Kevinrob\GuzzleCache\Storage\DoctrineCacheStorage;
use Kevinrob\GuzzleCache\Strategy\GreedyCacheStrategy;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Serializer\SerializerInterface;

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
     * @var Client $httpClientRiotApi
     */
    private $httpClientRiotApi;

    /**
     * @var SerializerInterface $serializer
     */
    private $serializer;

    /**
     * RiotApiService constructor.
     * @param ParameterBagInterface $params
     * @param SerializerInterface $serializer
     * @param Client $httpClientRiotApi
     */
    public function __construct(
        ParameterBagInterface $params,
        SerializerInterface $serializer,
        Client $httpClientRiotApi
    )
    {
        $this->serializer = $serializer;
        $this->httpClientRiotApi = $httpClientRiotApi;

        //// Initialize greedy cache for Riot API valorant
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

    public function getMatches() : Collection
    {
        //@TODO: This line will have to be removed when got Riot API key
        $jsonResult = file_get_contents('/var/www/examples/valorantMatchResult.json');

        //@TODO: Create DTO and unserialiaed here...
        $matches = new ArrayCollection();
        $matches[] = $this->serializer->deserialize($jsonResult, MatchDto::class, 'json');
        return $matches;
    }

    /**
     * @return Collection
     * @throws GuzzleException
     */
    public function getValorantAgents() : Collection
    {
        try {
            //@TODO: Mocked for the moment until we got Riot API key
            //$apiRequest = $this->httpClient->request(
            //    Request::METHOD_GET,
            //    '/val/content/v1/contents'
            //);
            //$content = json_decode((string)$apiRequest->getBody());

            //@TODO: This line will have to be removed when got Riot API key
            $jsonResult = file_get_contents('/var/www/examples/valorantContentResult.json');

            // Deserialize
            /**
             * @var ContentDto $contentDto
             */
            $contentDto = $this->serializer->deserialize($jsonResult, ContentDto::class, 'json');

            return $contentDto->getCharacters();

        } catch (GuzzleException $e) {
            throw $e;
        }
    }
}