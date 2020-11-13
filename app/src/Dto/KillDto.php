<?php


namespace App\Dto;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class KillDto
 * @package App\Dto
 */
class KillDto
{

    /**
     * @var int $timeSinceGameStartMillis
     */
    private $timeSinceGameStartMillis;

    /**
     * @var int $timeSinceRoundStartMillis
     */
    private $timeSinceRoundStartMillis;

    /**
     * @var string $killer
     */
    private $killer;

    /**
     * @var string $victim
     */
    private $victim;

    /**
     * @var LocationDto $victimLocation
     */
    private $victimLocation;

    /**
     * @var array $assistants
     */
    private $assistants;

    /**
     * @var Collection<PlayerLocationsDto> $playerLocations
     */
    private $playerLocations;

    /**
     * @var FinishingDamageDto $finishingDamage
     */
    private $finishingDamage;

    /**
     * KillDto constructor.
     */
    public function __construct()
    {
        $this->playerLocations = new ArrayCollection();
    }


    /**
     * @return int
     */
    public function getTimeSinceGameStartMillis(): int
    {
        return $this->timeSinceGameStartMillis;
    }

    /**
     * @param int $timeSinceGameStartMillis
     */
    public function setTimeSinceGameStartMillis(int $timeSinceGameStartMillis): void
    {
        $this->timeSinceGameStartMillis = $timeSinceGameStartMillis;
    }

    /**
     * @return int
     */
    public function getTimeSinceRoundStartMillis(): int
    {
        return $this->timeSinceRoundStartMillis;
    }

    /**
     * @param int $timeSinceRoundStartMillis
     */
    public function setTimeSinceRoundStartMillis(int $timeSinceRoundStartMillis): void
    {
        $this->timeSinceRoundStartMillis = $timeSinceRoundStartMillis;
    }

    /**
     * @return string
     */
    public function getKiller(): string
    {
        return $this->killer;
    }

    /**
     * @param string $killer
     */
    public function setKiller(string $killer): void
    {
        $this->killer = $killer;
    }

    /**
     * @return string
     */
    public function getVictim(): string
    {
        return $this->victim;
    }

    /**
     * @param string $victim
     */
    public function setVictim(string $victim): void
    {
        $this->victim = $victim;
    }

    /**
     * @return LocationDto
     */
    public function getVictimLocation(): LocationDto
    {
        return $this->victimLocation;
    }

    /**
     * @param LocationDto $victimLocation
     */
    public function setVictimLocation(LocationDto $victimLocation): void
    {
        $this->victimLocation = $victimLocation;
    }

    /**
     * @return array
     */
    public function getAssistants(): array
    {
        return $this->assistants;
    }

    /**
     * @param array $assistants
     */
    public function setAssistants(array $assistants): void
    {
        $this->assistants = $assistants;
    }

    /**
     * @return Collection
     */
    public function getPlayerLocations(): Collection
    {
        return $this->playerLocations;
    }

    /**
     * @param PlayerLocationsDto $playerLocation
     */
    public function addPlayerLocation(PlayerLocationsDto $playerLocation): void
    {
        $this->playerLocations[] = $playerLocation;
    }

    /**
     * @param PlayerLocationsDto $playerLocation
     */
    public function removePlayerLocation(PlayerLocationsDto $playerLocation): void
    {
        $this->playerLocations->removeElement($playerLocation);
    }

    /**
     * @return FinishingDamageDto
     */
    public function getFinishingDamage(): FinishingDamageDto
    {
        return $this->finishingDamage;
    }

    /**
     * @param FinishingDamageDto $finishingDamage
     */
    public function setFinishingDamage(FinishingDamageDto $finishingDamage): void
    {
        $this->finishingDamage = $finishingDamage;
    }


}