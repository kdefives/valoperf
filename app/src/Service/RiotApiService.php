<?php


namespace App\Service;


use App\Dto\Account\AccountDto;
use App\Dto\Account\ActiveShardDto;
use App\Dto\ContentDto;
use App\Dto\MatchDto;
use App\Dto\ValMatch\MatchlistDto;
use App\Dto\ValMatch\MatchlistEntryDto;
use App\Entity\Player;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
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
     * @var LoggerInterface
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
     * @param Player $player
     * @return Collection<int, MatchlistEntryDto> Return a collection of matches of $player.
     * @throws GuzzleException
     */
    public function getMatchLists(Player $player): Collection
    {
        try {
            // Built the URI to target the correct shard region for the current Player
            $regionalizedBaseUri = '';
            if($player->getActiveShardRegion() !== null)
            {
                $regionalizedBaseUri = str_replace(
                    '{{REGION}}',
                    $player->getActiveShardRegion(),
                    $this->valMatchRiotApiBaseUri
                );
            }

            $apiRequest = $this->httpClientRiotApi->request(
                'GET',
                $regionalizedBaseUri.'/val/match/v1/matchlists/by-puuid/'.$player->getPuuid()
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
     * @param Player $player
     * @return MatchDto Return matchDto information of $matchId
     * @throws GuzzleException
     */
    public function getMatch(string $matchId, Player $player): MatchDto
    {
        // Built the URI to target the correct shard region for the current Player
        $regionalizedBaseUri = '';
        if($player->getActiveShardRegion() !== null)
        {
            $regionalizedBaseUri = str_replace(
                '{{REGION}}',
                $player->getActiveShardRegion(),
                $this->valMatchRiotApiBaseUri
            );
        }

        $apiRequest = $this->httpClientRiotApi->request(
            'GET',
            $regionalizedBaseUri.'/val/match/v1/matches/'.$matchId
        );

        $jsonContent = $apiRequest->getBody()->__toString();

        return $this->serializer->deserialize($jsonContent, MatchDto::class, 'json');
    }

    /**
     * @param string $puuid
     * @return ActiveShardDto|null Return the ActiveShard region DTO. Null returned if no active
     * shard found.
     * @throws GuzzleException
     */
    public function getActiveShardRegion(string $puuid): ?ActiveShardDto
    {
        try {
            $apiRequest = $this->httpClientRiotApi->request(
                'GET',
                $this->accountRiotApiBaseUri . '/riot/account/v1/active-shards/by-game/val/by-puuid/' . $puuid
            );

            $jsonContent = $apiRequest->getBody()->__toString();

            return $this->serializer->deserialize($jsonContent, ActiveShardDto::class, 'json');

        }catch (GuzzleException $exception){

            // 404 Data not found - Could happen for players who never played any game in Valorant
            if($exception->getCode() === Response::HTTP_NOT_FOUND)
            {
                // Log this exception
                $this->logger->notice('404 not found catched, '
                    .'No active shard found - Detailled error : '
                    .$exception->getMessage());

                // Return null if no active shard found
                return null;
            }

            // Throw exception for all other exception cases
            throw $exception;
        }
    }
}