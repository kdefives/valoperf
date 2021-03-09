<?php


namespace App\Dto;

/**
 * Class AbilityDto
 * @package App\Dto
 */
class AbilityDto
{

    /**
     * @var string|null $grenadeEffects
     */
    private $grenadeEffects;

    /**
     * @var string|null $ability1Effects
     */
    private $ability1Effects;

    /**
     * @var string|null $ability2Effects
     */
    private $ability2Effects;

    /**
     * @var string|null $ultimateEffects
     */
    private $ultimateEffects;

    /**
     * @return string|null
     */
    public function getGrenadeEffects(): ?string
    {
        return $this->grenadeEffects;
    }

    /**
     * @param string|null $grenadeEffects
     */
    public function setGrenadeEffects(?string $grenadeEffects): void
    {
        $this->grenadeEffects = $grenadeEffects;
    }

    /**
     * @return string|null
     */
    public function getAbility1Effects(): ?string
    {
        return $this->ability1Effects;
    }

    /**
     * @param string|null $ability1Effects
     */
    public function setAbility1Effects(?string $ability1Effects): void
    {
        $this->ability1Effects = $ability1Effects;
    }

    /**
     * @return string|null
     */
    public function getAbility2Effects(): ?string
    {
        return $this->ability2Effects;
    }

    /**
     * @param string|null $ability2Effects
     */
    public function setAbility2Effects(?string $ability2Effects): void
    {
        $this->ability2Effects = $ability2Effects;
    }

    /**
     * @return string|null
     */
    public function getUltimateEffects(): ?string
    {
        return $this->ultimateEffects;
    }

    /**
     * @param string|null $ultimateEffects
     */
    public function setUltimateEffects(?string $ultimateEffects): void
    {
        $this->ultimateEffects = $ultimateEffects;
    }
}