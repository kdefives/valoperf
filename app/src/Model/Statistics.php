<?php


namespace App\Model;


class Statistics
{
    /**
     * List of Valorant available regions
     */
    const REGIONS = array(
        'AP' => 'AP',
        'BR' => 'BR',
        'EU' => 'EU',
        'KR' => 'KR',
        'LATAM' => 'LATAM',
        'NA' => 'NA'
    );

    /**
     * Representation (in number of day) of search time to serch statistics
     */
    const SEARCH_TIMELINE = array(
        'Since 1 week' => 7, //day
        'Since 1 month' => 30, //day
        'Since 3 month' => 90, //day
        'Since 6 month' => 180, //day
        'Since the beginning of the game' => 999999999 //day
    );

    /**
     * @var string $username
     *
     * Riot tag id (ie. wit#1234) used to display statistics
     */
    private $username;

    /**
     * @var string $region
     *
     * Riot region used to displayed statistics
     */
    private $region;

    /**
     * @var int $searchTimeline
     *
     * Timeline used to search statistics in the past (ie. last 1 weeks, last 1 one month...)
     */
    private $searchTimeline;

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
     * @return string
     */
    public function getUsername(): string
    {
        return $this->username;
    }

    /**
     * @param string $username
     */
    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    /**
     * @return string
     */
    public function getRegion(): string
    {
        return $this->region;
    }

    /**
     * @param string $region
     */
    public function setRegion(string $region): void
    {
        $this->region = $region;
    }

    /**
     * @return int
     */
    public function getSearchTimeline(): int
    {
        return $this->searchTimeline;
    }

    /**
     * @param int $searchTimeline
     */
    public function setSearchTimeline(int $searchTimeline): void
    {
        $this->searchTimeline = $searchTimeline;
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