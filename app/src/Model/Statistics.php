<?php


namespace App\Model;


class Statistics
{
    /**
     * Representation (in number of day) of search time to search statistics
     */
    const SEARCH_PERIOD = array(
        'Since 1 week' => 7, //day
        'Since 1 month' => 30, //day
        'Since 3 month' => 90, //day
        'Since 6 month' => 180, //day
        'Since the beginning of the game' => 999999999 //day
    );

    /**
     * @var int $searchPeriod
     *
     * Timeline used to search statistics in the past (ie. last 1 weeks, last 1 one month...)
     */
    private $searchPeriod;

    /**
     * @var float $killAverage
     *
     * Kill average
     */
    private $killAverage;

    /**
     * @var float $deathAverage
     *
     * Death average
     */
    private $deathAverage;

    /**
     * @var float $deathAverage
     *
     * Assist average
     */
    private $assistAverage;

    /**
     * @return int
     */
    public function getSearchPeriod(): int
    {
        return $this->searchPeriod;
    }

    /**
     * @param int $searchPeriod
     */
    public function setSearchPeriod(int $searchPeriod): void
    {
        $this->searchPeriod = $searchPeriod;
    }

    /**
     * @return float
     */
    public function getKillAverage(): float
    {
        return $this->killAverage;
    }

    /**
     * @param float $killAverage
     */
    public function setKillAverage(float $killAverage): void
    {
        $this->killAverage = $killAverage;
    }

    /**
     * @return float
     */
    public function getDeathAverage(): float
    {
        return $this->deathAverage;
    }

    /**
     * @param float $deathAverage
     */
    public function setDeathAverage(float $deathAverage): void
    {
        $this->deathAverage = $deathAverage;
    }

    /**
     * @return float
     */
    public function getAssistAverage(): float
    {
        return $this->assistAverage;
    }

    /**
     * @param float $assistAverage
     */
    public function setAssistAverage(float $assistAverage): void
    {
        $this->assistAverage = $assistAverage;
    }

    /**
     * Calculate player statistics and store result in attributes
     */
    public function calculateStats(): void
    {
        // @TODO : Replace the logic by calling Valorant API

        $this->killAverage = 10.4;
        $this->deathAverage = 9.8;
        $this->assistAverage = 7.4;
    }
}