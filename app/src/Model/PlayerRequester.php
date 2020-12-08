<?php


namespace App\Model;

/**
 * Class PlayerRequester
 * @package App\Model
 */
class PlayerRequester
{
    /**
     * @var string $username
     */
    private $username;

    /**
     * @var string $rank
     */
    private $rank;

    /**
     * @var int $relevance
     */
    private $relevance;

    /**
     * @var string $mainAgent1
     */
    private $mainAgent1;

    /**
     * @var string $mainAgent2
     */
    private $mainAgent2;

    /**
     * @var string $mainAgent2
     */
    private $mainAgent3;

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
    public function getRank(): string
    {
        return $this->rank;
    }

    /**
     * @param string $rank
     */
    public function setRank(string $rank): void
    {
        $this->rank = $rank;
    }

    /**
     * @return int
     */
    public function getRelevance(): int
    {
        return $this->relevance;
    }

    /**
     * @param int $relevance
     */
    public function setRelevance(int $relevance): void
    {
        $this->relevance = $relevance;
    }

    /**
     * @return string
     */
    public function getMainAgent1(): string
    {
        return $this->mainAgent1;
    }

    /**
     * @param string $mainAgent1
     */
    public function setMainAgent1(string $mainAgent1): void
    {
        $this->mainAgent1 = $mainAgent1;
    }

    /**
     * @return string
     */
    public function getMainAgent2(): string
    {
        return $this->mainAgent2;
    }

    /**
     * @param string $mainAgent2
     */
    public function setMainAgent2(string $mainAgent2): void
    {
        $this->mainAgent2 = $mainAgent2;
    }

    /**
     * @return string
     */
    public function getMainAgent3(): string
    {
        return $this->mainAgent3;
    }

    /**
     * @param string $mainAgent3
     */
    public function setMainAgent3(string $mainAgent3): void
    {
        $this->mainAgent3 = $mainAgent3;
    }


}