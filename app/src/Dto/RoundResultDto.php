<?php


namespace App\Dto;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class RoundResultDto
 * @package App\Dto
 */
class RoundResultDto
{
    /**
     * @var int $roundNum
     */
    private $roundNum;

    /**
     * @var string $roundResult
     */
    private $roundResult;

    /**
     * @var string $roundCeremony
     */
    private $roundCeremony;

    /**
     * @var string $winningTeam
     */
    private $winningTeam;

    /**
     * @var string|null $bombPlanter
     */
    private $bombPlanter;

    /**
     * @var string|null $bombDefuser
     */
    private $bombDefuser;

    /**
     * @var int $plantRoundTime
     */
    private $plantRoundTime;

    /**
     * @var Collection<int, PlayerLocationsDto>|null $plantPlayerLocations
     */
    private $plantPlayerLocations;

    /**
     * @var LocationDto $plantLocation
     */
    private $plantLocation;

    /**
     * @var string $plantSite
     */
    private $plantSite;

    /**
     * @var int $defuseRoundTime
     */
    private $defuseRoundTime;

    /**
     * @var Collection<int, PlayerLocationsDto>|null $defusePlayerLocations
     */
    private $defusePlayerLocations;

    /**
     * @var LocationDto $defuseLocation
     */
    private $defuseLocation;

    /**
     * @var Collection<int, PlayerRoundStatsDto> $playerStats
     */
    private $playerStats;

    /**
     * @var string $roundResultCode
     */
    private $roundResultCode;

    /**
     * RoundResultDto constructor.
     */
    public function __construct()
    {
        $this->plantPlayerLocations = new ArrayCollection();
        $this->defusePlayerLocations = new ArrayCollection();
        $this->playerStats = new ArrayCollection();
    }

    /**
     * @return int
     */
    public function getRoundNum(): int
    {
        return $this->roundNum;
    }

    /**
     * @param int $roundNum
     */
    public function setRoundNum(int $roundNum): void
    {
        $this->roundNum = $roundNum;
    }

    /**
     * @return string
     */
    public function getRoundResult(): string
    {
        return $this->roundResult;
    }

    /**
     * @param string $roundResult
     */
    public function setRoundResult(string $roundResult): void
    {
        $this->roundResult = $roundResult;
    }

    /**
     * @return string
     */
    public function getRoundCeremony(): string
    {
        return $this->roundCeremony;
    }

    /**
     * @param string $roundCeremony
     */
    public function setRoundCeremony(string $roundCeremony): void
    {
        $this->roundCeremony = $roundCeremony;
    }

    /**
     * @return string
     */
    public function getWinningTeam(): string
    {
        return $this->winningTeam;
    }

    /**
     * @param string $winningTeam
     */
    public function setWinningTeam(string $winningTeam): void
    {
        $this->winningTeam = $winningTeam;
    }

    /**
     * @return string|null
     */
    public function getBombPlanter(): ?string
    {
        return $this->bombPlanter;
    }

    /**
     * @param string|null $bombPlanter
     */
    public function setBombPlanter(?string $bombPlanter): void
    {
        $this->bombPlanter = $bombPlanter;
    }

    /**
     * @return string|null
     */
    public function getBombDefuser(): ?string
    {
        return $this->bombDefuser;
    }

    /**
     * @param string|null $bombDefuser
     */
    public function setBombDefuser(?string $bombDefuser): void
    {
        $this->bombDefuser = $bombDefuser;
    }

    /**
     * @return int
     */
    public function getPlantRoundTime(): int
    {
        return $this->plantRoundTime;
    }

    /**
     * @param int $plantRoundTime
     */
    public function setPlantRoundTime(int $plantRoundTime): void
    {
        $this->plantRoundTime = $plantRoundTime;
    }

    /**
     * @return LocationDto
     */
    public function getPlantLocation(): LocationDto
    {
        return $this->plantLocation;
    }

    /**
     * @param LocationDto $plantLocation
     */
    public function setPlantLocation(LocationDto $plantLocation): void
    {
        $this->plantLocation = $plantLocation;
    }

    /**
     * @return string
     */
    public function getPlantSite(): string
    {
        return $this->plantSite;
    }

    /**
     * @param string $plantSite
     */
    public function setPlantSite(string $plantSite): void
    {
        $this->plantSite = $plantSite;
    }

    /**
     * @return int
     */
    public function getDefuseRoundTime(): int
    {
        return $this->defuseRoundTime;
    }

    /**
     * @param int $defuseRoundTime
     */
    public function setDefuseRoundTime(int $defuseRoundTime): void
    {
        $this->defuseRoundTime = $defuseRoundTime;
    }

    /**
     * @return LocationDto
     */
    public function getDefuseLocation(): LocationDto
    {
        return $this->defuseLocation;
    }

    /**
     * @param LocationDto $defuseLocation
     */
    public function setDefuseLocation(LocationDto $defuseLocation): void
    {
        $this->defuseLocation = $defuseLocation;
    }

    /**
     * @return string
     */
    public function getRoundResultCode(): string
    {
        return $this->roundResultCode;
    }

    /**
     * @param string $roundResultCode
     */
    public function setRoundResultCode(string $roundResultCode): void
    {
        $this->roundResultCode = $roundResultCode;
    }

    /**
     * @return Collection<int, PlayerLocationsDto>|null
     */
    public function getPlantPlayerLocations(): ?Collection
    {
        return $this->plantPlayerLocations;
    }

    /**
     * @param PlayerLocationsDto $plantPlayerLocation
     */
    public function addPlantPlayerLocation(PlayerLocationsDto $plantPlayerLocation): void
    {
        $this->plantPlayerLocations[] = $plantPlayerLocation;
    }

    /**
     * @param PlayerLocationsDto $plantPlayerLocation
     */
    public function removePlantPlayerLocation(PlayerLocationsDto $plantPlayerLocation): void
    {
        if($this->plantPlayerLocations !== null)
        {
            $this->plantPlayerLocations->removeElement($plantPlayerLocation);
        }
    }

    /**
     * @return Collection<int, PlayerLocationsDto>|null
     */
    public function getDefusePlayerLocations(): ?Collection
    {
        return $this->defusePlayerLocations;
    }

    /**
     * @param PlayerLocationsDto $defusePlayerLocation
     */
    public function addDefusePlayerLocation(PlayerLocationsDto $defusePlayerLocation): void
    {
        $this->defusePlayerLocations[] = $defusePlayerLocation;
    }

    /**
     * @param PlayerLocationsDto $defusePlayerLocation
     */
    public function removeDefusePlayerLocation(PlayerLocationsDto $defusePlayerLocation): void
    {
        if($this->defusePlayerLocations !== null)
        {
            $this->defusePlayerLocations->removeElement($defusePlayerLocation);
        }
    }

    /**
     * @return Collection<int, PlayerRoundStatsDto>
     */
    public function getPlayerStats(): Collection
    {
        return $this->playerStats;
    }

    /**
     * @param PlayerRoundStatsDto $playerStat
     */
    public function addPlayerStat(PlayerRoundStatsDto $playerStat): void
    {
        $this->playerStats[] = $playerStat;
    }

    /**
     * @param PlayerRoundStatsDto $playerStat
     */
    public function removePlayerStat(PlayerRoundStatsDto $playerStat): void
    {
        $this->playerStats->removeElement($playerStat);
    }
}