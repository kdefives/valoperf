<?php


namespace App\Model;

/**
 * Class AggregatedGameStatistic
 * @package App\Model
 *
 * Model representation of aggregated and calculated player game statistics.
 */
class AggregatedGameStatistic
{

    /**
     * @var int
     */
    private $totalMatchPlayed;

    /**
     * @var int
     */
    private $winRate;

    /**
     * @var int
     */
    private $killAverage;

    /**
     * @var int
     */
    private $deathAverage;

    /**
     * @var int
     */
    private $assistAverage;

    /**
     * @var int
     */
    private $scoreAverage;

    /**
     * @var int
     */
    private $totalHeadshot;

    /**
     * @var int
     */
    private $totalBodyShot;

    /**
     * @var int
     */
    private $totalLegshot;

    /**
     * @return int
     */
    public function getTotalMatchPlayed(): int
    {
        return $this->totalMatchPlayed;
    }

    /**
     * @param int $totalMatchPlayed
     */
    public function setTotalMatchPlayed(int $totalMatchPlayed): void
    {
        $this->totalMatchPlayed = $totalMatchPlayed;
    }

    /**
     * @return int
     */
    public function getWinRate(): int
    {
        return $this->winRate;
    }

    /**
     * @param int $winRate
     */
    public function setWinRate(int $winRate): void
    {
        $this->winRate = $winRate;
    }

    /**
     * @return int
     */
    public function getKillAverage(): int
    {
        return $this->killAverage;
    }

    /**
     * @param int $killAverage
     */
    public function setKillAverage(int $killAverage): void
    {
        $this->killAverage = $killAverage;
    }

    /**
     * @return int
     */
    public function getDeathAverage(): int
    {
        return $this->deathAverage;
    }

    /**
     * @param int $deathAverage
     */
    public function setDeathAverage(int $deathAverage): void
    {
        $this->deathAverage = $deathAverage;
    }

    /**
     * @return int
     */
    public function getAssistAverage(): int
    {
        return $this->assistAverage;
    }

    /**
     * @param int $assistAverage
     */
    public function setAssistAverage(int $assistAverage): void
    {
        $this->assistAverage = $assistAverage;
    }

    /**
     * @return int
     */
    public function getScoreAverage(): int
    {
        return $this->scoreAverage;
    }

    /**
     * @param int $scoreAverage
     */
    public function setScoreAverage(int $scoreAverage): void
    {
        $this->scoreAverage = $scoreAverage;
    }

    /**
     * @return int
     */
    public function getTotalHeadshot(): int
    {
        return $this->totalHeadshot;
    }

    /**
     * @param int $totalHeadshot
     */
    public function setTotalHeadshot(int $totalHeadshot): void
    {
        $this->totalHeadshot = $totalHeadshot;
    }

    /**
     * @return int
     */
    public function getTotalBodyShot(): int
    {
        return $this->totalBodyShot;
    }

    /**
     * @param int $totalBodyShot
     */
    public function setTotalBodyShot(int $totalBodyShot): void
    {
        $this->totalBodyShot = $totalBodyShot;
    }

    /**
     * @return int
     */
    public function getTotalLegshot(): int
    {
        return $this->totalLegshot;
    }

    /**
     * @param int $totalLegshot
     */
    public function setTotalLegshot(int $totalLegshot): void
    {
        $this->totalLegshot = $totalLegshot;
    }
}