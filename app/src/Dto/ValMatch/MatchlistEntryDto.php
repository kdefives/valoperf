<?php


namespace App\Dto\ValMatch;

/**
 * Class MatchlistEntryDto
 * @package App\Dto\ValMatch
 */
class MatchlistEntryDto
{
    /**
     * @var string $matchId
     */
    private $matchId;

    /**
     * @var int $gameStartTimeMillis
     */
    private $gameStartTimeMillis;

    /**
     * @var string $teamId
     */
    private $teamId;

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
     * @return int
     */
    public function getGameStartTimeMillis(): int
    {
        return $this->gameStartTimeMillis;
    }

    /**
     * @param int $gameStartTimeMillis
     */
    public function setGameStartTimeMillis(int $gameStartTimeMillis): void
    {
        $this->gameStartTimeMillis = $gameStartTimeMillis;
    }

    /**
     * @return string
     */
    public function getTeamId(): string
    {
        return $this->teamId;
    }

    /**
     * @param string $teamId
     */
    public function setTeamId(string $teamId): void
    {
        $this->teamId = $teamId;
    }


}