<?php


namespace App\Dto;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class PlayerRoundStatsDto
 * @package App\Dto
 */
class PlayerRoundStatsDto
{

    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var Collection<int, KillDto> $kills
     */
    private $kills;

    /**
     * @var Collection<int, DamageDto> $damage;
     */
    private $damage;

    /**
     * @var int $score
     */
    private $score;

    /**
     * @var EconomyDto $economy
     */
    private $economy;

    /**
     * @var AbilityDto $ability
     */
    private $ability;

    /**
     * PlayerRoundStatsDto constructor.
     */
    public function __construct()
    {
        $this->kills = new ArrayCollection();
        $this->damage = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, KillDto>
     */
    public function getKills(): Collection
    {
        return $this->kills;
    }

    /**
     * @param KillDto $kill
     */
    public function addKill(KillDto $kill): void
    {
        $this->kills[] = $kill;
    }

    /**
     * @param KillDto $kill
     */
    public function removeKill(KillDto $kill): void
    {
        $this->kills->removeElement($kill);
    }

    /**
     * @return Collection<int, DamageDto>
     */
    public function getDamage(): Collection
    {
        return $this->damage;
    }

    /**
     * @param DamageDto $damage
     */
    public function addDamage(DamageDto $damage): void
    {
        $this->damage[] = $damage;
    }

    /**
     * @param DamageDto $damage
     */
    public function removeDamage(DamageDto $damage): void
    {
        $this->damage->removeElement($damage);
    }

    /**
     * @return EconomyDto
     */
    public function getEconomy(): EconomyDto
    {
        return $this->economy;
    }

    /**
     * @param EconomyDto $economy
     */
    public function setEconomy(EconomyDto $economy): void
    {
        $this->economy = $economy;
    }

    /**
     * @return AbilityDto
     */
    public function getAbility(): AbilityDto
    {
        return $this->ability;
    }

    /**
     * @param AbilityDto $ability
     */
    public function setAbility(AbilityDto $ability): void
    {
        $this->ability = $ability;
    }
}