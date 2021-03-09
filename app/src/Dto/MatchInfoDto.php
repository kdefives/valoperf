<?php


namespace App\Dto;

/**
 * Class MatchInfoDto
 * @package App\Dto
 */
class MatchInfoDto
{
    /**
     * @var string $matchId
     */
    private $matchId;

    /**
     * @var string $mapId
     */
    private $mapId;

    /**
     * @var int $gameLengthMillis
     */
    private $gameLengthMillis;

    /**
     * @var int $gameStartMillis
     */
    private $gameStartMillis;

    /**
     * @var string $provisioningFlowId
     */
    private $provisioningFlowId;

    /**
     * @var bool $isCompleted
     */
    private $isCompleted;

    /**
     * @var string $customGameName
     */
    private $customGameName;

    /**
     * @var string $queueId
     */
    private $queueId;

    /**
     * @var string $gameMode
     */
    private $gameMode;

    /**
     * @var bool $isRanked
     */
    private $isRanked;

    /**
     * @var string $seasonId
     */
    private $seasonId;

    /**
     * @return string
     */
    public function getMatchId(): string
    {
        return $this->matchId;
    }

    /**
     * @param string $matchId
     */
    public function setMatchId(string $matchId): void
    {
        $this->matchId = $matchId;
    }

    /**
     * @return string
     */
    public function getMapId(): string
    {
        return $this->mapId;
    }

    /**
     * @param string $mapId
     */
    public function setMapId(string $mapId): void
    {
        $this->mapId = $mapId;
    }

    /**
     * @return int
     */
    public function getGameLengthMillis(): int
    {
        return $this->gameLengthMillis;
    }

    /**
     * @param int $gameLengthMillis
     */
    public function setGameLengthMillis(int $gameLengthMillis): void
    {
        $this->gameLengthMillis = $gameLengthMillis;
    }

    /**
     * @return int
     */
    public function getGameStartMillis(): int
    {
        return $this->gameStartMillis;
    }

    /**
     * @param int $gameStartMillis
     */
    public function setGameStartMillis(int $gameStartMillis): void
    {
        $this->gameStartMillis = $gameStartMillis;
    }

    /**
     * @return string
     */
    public function getProvisioningFlowId(): string
    {
        return $this->provisioningFlowId;
    }

    /**
     * @param string $provisioningFlowId
     */
    public function setProvisioningFlowId(string $provisioningFlowId): void
    {
        $this->provisioningFlowId = $provisioningFlowId;
    }

    /**
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->isCompleted;
    }

    /**
     * @param bool $isCompleted
     */
    public function setIsCompleted(bool $isCompleted): void
    {
        $this->isCompleted = $isCompleted;
    }

    /**
     * @return string
     */
    public function getCustomGameName(): string
    {
        return $this->customGameName;
    }

    /**
     * @param string $customGameName
     */
    public function setCustomGameName(string $customGameName): void
    {
        $this->customGameName = $customGameName;
    }

    /**
     * @return string
     */
    public function getQueueId(): string
    {
        return $this->queueId;
    }

    /**
     * @param string $queueId
     */
    public function setQueueId(string $queueId): void
    {
        $this->queueId = $queueId;
    }

    /**
     * @return string
     */
    public function getGameMode(): string
    {
        return $this->gameMode;
    }

    /**
     * @param string $gameMode
     */
    public function setGameMode(string $gameMode): void
    {
        $this->gameMode = $gameMode;
    }

    /**
     * @return bool
     */
    public function isRanked(): bool
    {
        return $this->isRanked;
    }

    /**
     * @param bool $isRanked
     */
    public function setIsRanked(bool $isRanked): void
    {
        $this->isRanked = $isRanked;
    }

    /**
     * @return string
     */
    public function getSeasonId(): string
    {
        return $this->seasonId;
    }

    /**
     * @param string $seasonId
     */
    public function setSeasonId(string $seasonId): void
    {
        $this->seasonId = $seasonId;
    }
}