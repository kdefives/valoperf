<?php


namespace App\Dto;

/**
 * Class PlayerStatsDto
 * @package App\Dto
 */
class PlayerStatsDto
{

    /**
     * @var int $score
     */
    private $score;

    /**
     * @var int $roundsPlayed
     */
    private $roundsPlayed;

    /**
     * @var int $kills
     */
    private $kills;

    /**
     * @var int $deaths
     */
    private $deaths;

    /**
     * @var int $assists
     */
    private $assists;

    /**
     * @var int $playtimeMillis
     */
    private $playtimeMillis;

    /**
     * @var AbilityCastsDto $abilityCasts
     */
    private $abilityCasts;

    /**
     * @return int
     */
    public function getScore(): int
    {
        return $this->score;
    }

    /**
     * @param int $score
     */
    public function setScore(int $score): void
    {
        $this->score = $score;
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
    public function getKills(): int
    {
        return $this->kills;
    }

    /**
     * @param int $kills
     */
    public function setKills(int $kills): void
    {
        $this->kills = $kills;
    }

    /**
     * @return int
     */
    public function getDeaths(): int
    {
        return $this->deaths;
    }

    /**
     * @param int $deaths
     */
    public function setDeaths(int $deaths): void
    {
        $this->deaths = $deaths;
    }

    /**
     * @return int
     */
    public function getAssists(): int
    {
        return $this->assists;
    }

    /**
     * @param int $assists
     */
    public function setAssists(int $assists): void
    {
        $this->assists = $assists;
    }

    /**
     * @return int
     */
    public function getPlaytimeMillis(): int
    {
        return $this->playtimeMillis;
    }

    /**
     * @param int $playtimeMillis
     */
    public function setPlaytimeMillis(int $playtimeMillis): void
    {
        $this->playtimeMillis = $playtimeMillis;
    }

    /**
     * @return AbilityCastsDto
     */
    public function getAbilityCasts(): AbilityCastsDto
    {
        return $this->abilityCasts;
    }

    /**
     * @param AbilityCastsDto $abilityCasts
     */
    public function setAbilityCasts(AbilityCastsDto $abilityCasts): void
    {
        $this->abilityCasts = $abilityCasts;
    }
}