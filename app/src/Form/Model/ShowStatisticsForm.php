<?php


namespace App\Form\Model;

/**
 * Class ShowStatisticsForm
 * @package App\Model
 */
class ShowStatisticsForm
{
    /**
     * Representation (in number of day) of search time to search statistics
     */
    const SEARCH_PERIOD = array(
        'Since the beginning of the game' => 999999999, //day
        'Since 1 week' => 7, //day
        'Since 1 month' => 30, //day
        'Since 3 months' => 90, //day
        'Since 6 months' => 180 //day
    );

    const QUEUE_ID = array(
        'Competitive' => 'competitive', // ranked
        'Unranked' => 'unrated' // Unranked
    );

    /**
     * @var int
     *
     * Timeline used to search statistics in the past (ie. last 1 weeks, last 1 one month...)
     */
    private $searchPeriod;

    /**
     * @var string
     */
    private $queueId;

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
}