<?php


namespace App\Dto;

/**
 * Class AbilityCastsDto
 * @package App\Dto
 */
class AbilityCastsDto
{
    /**
     * @var int $grenadeCasts
     */
    private $grenadeCasts;

    /**
     * @var int $ability1Casts
     */
    private $ability1Casts;

    /**
     * @var int $ability2Casts
     */
    private $ability2Casts;

    /**
     * @var int $ultimateCasts
     */
    private $ultimateCasts;

    /**
     * @return int
     */
    public function getGrenadeCasts(): int
    {
        return $this->grenadeCasts;
    }

    /**
     * @param int $grenadeCasts
     */
    public function setGrenadeCasts(int $grenadeCasts): void
    {
        $this->grenadeCasts = $grenadeCasts;
    }

    /**
     * @return int
     */
    public function getAbility1Casts(): int
    {
        return $this->ability1Casts;
    }

    /**
     * @param int $ability1Casts
     */
    public function setAbility1Casts(int $ability1Casts): void
    {
        $this->ability1Casts = $ability1Casts;
    }

    /**
     * @return int
     */
    public function getAbility2Casts(): int
    {
        return $this->ability2Casts;
    }

    /**
     * @param int $ability2Casts
     */
    public function setAbility2Casts(int $ability2Casts): void
    {
        $this->ability2Casts = $ability2Casts;
    }

    /**
     * @return int
     */
    public function getUltimateCasts(): int
    {
        return $this->ultimateCasts;
    }

    /**
     * @param int $ultimateCasts
     */
    public function setUltimateCasts(int $ultimateCasts): void
    {
        $this->ultimateCasts = $ultimateCasts;
    }
}