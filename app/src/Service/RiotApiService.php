<?php


namespace App\Service;


use App\Dto\Account\AccountDto;
use App\Dto\ContentDto;
use App\Dto\MatchDto;
use App\Dto\ValMatch\MatchlistDto;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * Class RiotApiService to call API
 * @package App\Service
 */
class RiotApiService
{

    /**
     * @var Client $httpClientRiotApi
     */
    private $httpClientRiotApi;

    /**
     * @var SerializerInterface $serializer
     */
    private $serializer;

    /**
     * @var string $accountRiotApiBaseUri
     */
    private $accountRiotApiBaseUri;

    /**
     * @var string $valMatchRiotApiBaseUri
     */
    private $valMatchRiotApiBaseUri;

    /**
     * RiotApiService constructor.
     * @param SerializerInterface $serializer
     * @param Client $httpClientRiotApi
     * @param string $accountRiotApiBaseUri
     * @param string $valMatchRiotApiBaseUri
     */
    public function __construct(
        SerializerInterface $serializer,
        Client $httpClientRiotApi,
        string $accountRiotApiBaseUri,
        string $valMatchRiotApiBaseUri
    )
    {
        $this->serializer = $serializer;
        $this->httpClientRiotApi = $httpClientRiotApi;
        $this->accountRiotApiBaseUri = $accountRiotApiBaseUri;
        $this->valMatchRiotApiBaseUri = $valMatchRiotApiBaseUri;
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

    /**
     * @param string $gameName
     * @param string $tagLine
     * @return string Puuid of the $gameName # $tagLine
     * @throws GuzzleException
     *
     * Get the Puuid from Riot API using gameName#tagLine.
     */
    public function getPuuid(string $gameName, string $tagLine): string
    {
        $apiRequest = $this->httpClientRiotApi->request(
            'GET',
            $this->accountRiotApiBaseUri.'/riot/account/v1/accounts/by-riot-id/'.$gameName.'/'.$tagLine
        );

        $jsonContent = $apiRequest->getBody()->__toString();

        /**
         * @var AccountDto $accountDto
         */
        $accountDto = $this->serializer->deserialize($jsonContent, AccountDto::class, 'json');

        return $accountDto->getPuuid();
    }

    /**
     * @param string $puuid
     * @return Collection Return a collection of matches of $puuid.
     * @throws GuzzleException
     */
    public function getMatchLists(string $puuid): Collection
    {
        $apiRequest = $this->httpClientRiotApi->request(
            'GET',
            $this->valMatchRiotApiBaseUri.'/val/match/v1/matchlists/by-puuid/'.$puuid
        );

        $jsonContent = $apiRequest->getBody()->__toString();

        /**
         * @var MatchlistDto $matchlistDto
         */
        $matchlistDto = $this->serializer->deserialize($jsonContent, MatchlistDto::class, 'json');

        return $matchlistDto->getHistorys();
    }

    /**
     * @param string $matchId
     * @return MatchDto Return matchDto informations of $matchId
     * @throws GuzzleException
     */
    public function getMatch(string $matchId): MatchDto
    {
        $apiRequest = $this->httpClientRiotApi->request(
            'GET',
            $this->valMatchRiotApiBaseUri.'/val/match/v1/matches/'.$matchId
        );

        $jsonContent = $apiRequest->getBody()->__toString();

        return $this->serializer->deserialize($jsonContent, MatchDto::class, 'json');
    }
}