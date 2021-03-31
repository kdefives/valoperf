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
        'stats.form.period.all' => 999999999, //day
        'stats.form.period.1_week' => 7, //day
        'stats.form.period.1_month' => 30, //day
        'stats.form.period.3_months' => 90, //day
        'stats.form.period.6_months' => 180 //day
    );

    const QUEUE_ID = array(
        'stats.form.mode.competitive' => 'competitive', // ranked
        'stats.form.mode.unranked' => 'unrated' // Unranked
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