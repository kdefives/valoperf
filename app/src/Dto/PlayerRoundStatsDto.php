<?php


namespace App\Dto;

/**
 * Class PlayerRoundStatsDto
 * @package App\Dto
 */
class PlayerRoundStatsDto
{
    //@TODO : Continue to add attributes (kills, damage, economy and ability)

    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var int $score
     */
    private $score;

    /**
     * @return string
     */
    public function getPuuid(): string
    {
        return $this->puuid;
    }

    /**
     * @param string $puuid
     */
    public function setPuuid(string $puuid): void
    {
        $this->puuid = $puuid;
    }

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


}