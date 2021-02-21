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
use Monolog\Logger;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * Class RiotApiService to call API
 * @package App\Service
 */
class RiotApiService
{
    /**
     * Locale for localizedNames
     */
    const LOCALE_EN_US = 'en-US';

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
     * @var string $valContentRiotApiBaseUri
     */
    private $valContentRiotApiBaseUri;

    /**
     * @var Logger
     */
    protected $logger;

    /**
     * RiotApiService constructor.
     * @param SerializerInterface $serializer
     * @param LoggerInterface $logger
     * @param Client $httpClientRiotApi
     * @param string $accountRiotApiBaseUri
     * @param string $valMatchRiotApiBaseUri
     * @param string $valContentRiotApiBaseUri
     */
    public function __construct(
        SerializerInterface $serializer,
        LoggerInterface $logger,
        Client $httpClientRiotApi,
        string $accountRiotApiBaseUri,
        string $valMatchRiotApiBaseUri,
        string $valContentRiotApiBaseUri
    )
    {
        $this->serializer = $serializer;
        $this->logger = $logger;
        $this->httpClientRiotApi = $httpClientRiotApi;
        $this->accountRiotApiBaseUri = $accountRiotApiBaseUri;
        $this->valMatchRiotApiBaseUri = $valMatchRiotApiBaseUri;
        $this->valContentRiotApiBaseUri = $valContentRiotApiBaseUri;
    }

    /**
     * @param string|null $locale Optional, specify locale wanted. If null, all locales will be
     * retreived.
     * @return ContentDto Valorant content informations DTO (agents ID, seasons ID, maps ID...)
     * @throws GuzzleException
     */
    public function getValorantContent(string $locale = null) : ContentDto
    {
        $options = [];
        // Prepare parameters if needed
        if(!is_null($locale))
        {
            $options = [
                'query' => ['locale' => $locale]
            ];
        }

        $apiRequest = $this->httpClientRiotApi->request(
            'GET',
            $this->valContentRiotApiBaseUri.'/val/content/v1/contents',
            $options
        );
        $jsonResult = $apiRequest->getBody()->__toString();

        // Deserialize
        /**
         * @var ContentDto $contentDto
         */
        return $this->serializer->deserialize($jsonResult, ContentDto::class, 'json');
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
        try {
            $apiRequest = $this->httpClientRiotApi->request(
                'GET',
                $this->valMatchRiotApiBaseUri . '/val/match/v1/matchlists/by-puuid/' . $puuid
            );

            $jsonContent = $apiRequest->getBody()->__toString();

            /**
             * @var MatchlistDto $matchlistDto
             */
            $matchlistDto = $this->serializer->deserialize($jsonContent, MatchlistDto::class, 'json');

            return $matchlistDto->getHistorys();

        }catch (GuzzleException $exception){

            // 404 Data not found - Could happen for players who never played any game in Valorant
            if($exception->getCode() === Response::HTTP_NOT_FOUND)
            {
                // Log this exception
                $this->logger->notice('HTTP 404 NOT FOUND catched, empty ArrayCollection of '
                    .'match history will be returned for this player - Detailled error : '
                    .$exception->getMessage());

                // Return an empty collection to simulate "no match found"
                return new ArrayCollection();
            }

            // Throw exception for all other exception cases
            throw $exception;
        }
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