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
    public function getLegshotAverage(): int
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
}