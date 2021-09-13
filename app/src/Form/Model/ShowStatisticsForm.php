<?php


namespace App\Form\Model;

use DateTime;

/**
 * Class ShowStatisticsForm
 * @package App\Model
 */
class ShowStatisticsForm
{

    const QUEUE_ID = array(
        'stats.form.mode.competitive' => 'competitive', // ranked
        'stats.form.mode.custom' => 'custom', // Custom
        'stats.form.mode.unranked' => 'unrated' // Unranked
    );

    /**
     * @var int
     *
     * Timeline used to search statistics in the past (ie. last 1 weeks, last 1 one month...)
     */
    private $searchPeriod;


    /**
     * @var DateTime
     */
    private $searchStartAt;

    /**
     * @var DateTime
     */
    private $searchEndAt;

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
     * @return DateTime
     */
    public function getSearchStartAt(): ?DateTime
    {
        return $this->searchStartAt;
    }

    /**
     * @param DateTime $searchStartAt
     */
    public function setSearchStartAt(DateTime $searchStartAt): void
    {
        $this->searchStartAt = $searchStartAt;
    }

    /**
     * @return DateTime
     */
    public function getSearchEndAt(): ?DateTime
    {
        return $this->searchEndAt;
    }

    /**
     * @param DateTime $searchEndAt
     */
    public function setSearchEndAt(DateTime $searchEndAt): void
    {
        $this->searchEndAt = $searchEndAt;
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