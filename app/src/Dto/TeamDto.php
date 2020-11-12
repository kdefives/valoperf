<?php


namespace App\Dto;

/**
 * Class TeamDto
 * @package App\Dto
 */
class TeamDto
{
    /**
     * @var string $teamId
     */
    private $teamId;

    /**
     * @var bool $won
     */
    private $won;

    /**
     * @var int $roundsPlayed
     */
    private $roundsPlayed;

    /**
     * @var int $roundsWon
     */
    private $roundsWon;

    /**
     * @var int $numPoints
     */
    private $numPoints;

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

    /**
     * @return bool
     */
    public function isWon(): bool
    {
        return $this->won;
    }

    /**
     * @param bool $won
     */
    public function setWon(bool $won): void
    {
        $this->won = $won;
    }

    /**
     * @return int
     */
    public function getRoundsPlayed(): int
    {
        return $this->roundsPlayed;
    }

    /**
     * @param int $roundsPlayed
     */
    public function setRoundsPlayed(int $roundsPlayed): void
    {
        $this->roundsPlayed = $roundsPlayed;
    }

    /**
     * @return int
     */
    public function getRoundsWon(): int
    {
        return $this->roundsWon;
    }

    /**
     * @param int $roundsWon
     */
    public function setRoundsWon(int $roundsWon): void
    {
        $this->roundsWon = $roundsWon;
    }

    /**
     * @return int
     */
    public function getNumPoints(): int
    {
        return $this->numPoints;
    }

    /**
     * @param int $numPoints
     */
    public function setNumPoints(int $numPoints): void
    {
        $this->numPoints = $numPoints;
    }
}