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
    private $matchCount;

    /**
     * @var int
     */
    private $winCount;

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
     * @var float
     */
    private $headshotAverage;

    /**
     * @var float
     */
    private $bodyshotAverage;

    /**
     * @var float
     */
    private $legshotAverage;

    /**
     * @return int
     */
    public function getMatchCount(): int
    {
        return $this->matchCount;
    }

    /**
     * @param int $matchCount
     */
    public function setMatchCount(int $matchCount): void
    {
        $this->matchCount = $matchCount;
    }

    /**
     * @return int
     */
    public function getWinCount(): int
    {
        return $this->winCount;
    }

    /**
     * @param int $winCount
     */
    public function setWinCount(int $winCount): void
    {
        $this->winCount = $winCount;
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
     * @return float
     */
    public function getHeadshotAverage(): float
    {
        return $this->headshotAverage;
    }

    /**
     * @param float $headshotAverage
     */
    public function setHeadshotAverage(float $headshotAverage): void
    {
        $this->headshotAverage = $headshotAverage;
    }

    /**
     * @return float
     */
    public function getBodyshotAverage(): float
    {
        return $this->bodyshotAverage;
    }

    /**
     * @param float $bodyshotAverage
     */
    public function setBodyshotAverage(float $bodyshotAverage): void
    {
        $this->bodyshotAverage = $bodyshotAverage;
    }

    /**
     * @return float
     */
    public function getLegshotAverage(): float
    {
        return $this->legshotAverage;
    }

    /**
     * @param float $legshotAverage
     */
    public function setLegshotAverage(float $legshotAverage): void
    {
        $this->legshotAverage = $legshotAverage;
    }

    /**
     * @return float|null Value of the headshot rate. Null value returned if all averages
     * are equal to zero (impossible to devide by zero).
     * Calcul the headshot rate by using headshot, bodyshot and legshot.
     */
    public function getHeadshotRate(): ?float
    {
        $totalAverages = $this->headshotAverage + $this->bodyshotAverage + $this->legshotAverage;
        // Impossible to divide by 0
        if($totalAverages == 0)
        {
            return null;
        }

        return $this->headshotAverage * 100 / $totalAverages;
    }

    /**
     * @return float|null Value of the bodyshot rate. Null value returned if all averages
     * are equal to zero (impossible to devide by zero).
     * Calcul the bodyshot rate by using headshot, bodyshot and legshot.
     */
    public function getBodyshotRate(): ?float
    {
        $totalAverages = $this->headshotAverage + $this->bodyshotAverage + $this->legshotAverage;
        // Impossible to divide by 0
        if($totalAverages == 0)
        {
            return null;
        }

        return $this->bodyshotAverage * 100 / $totalAverages;
    }

    /**
     * @return float|null Value of the legshot rate. Null value returned if all averages
     * are equal to zero (impossible to devide by zero).
     * Calcul the legshot rate by using headshot, bodyshot and legshot.
     */
    public function getLegshotRate(): ?float
    {
        $totalAverages = $this->headshotAverage + $this->bodyshotAverage + $this->legshotAverage;
        // Impossible to divide by 0
        if($totalAverages == 0)
        {
            return null;
        }

        return $this->legshotAverage * 100 / $totalAverages;
    }

    /**
     * @return float|null Win rate value in percentage. Null returned if total match
     * is equals to zero (because divide by 0 impossible).
     */
    public function getWinRate(): ?float
    {
        // Impossible to divide by 0
        if($this->matchCount == 0)
        {
            return null;
        }

        return $this->winCount * 100 / $this->matchCount;
    }
}