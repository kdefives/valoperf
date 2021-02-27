<?php


namespace App\Dto\ValMatch;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\SerializedName;

/**
 * Class MatchlistDto
 * @package App\Dto\ValMatch
 */
class MatchlistDto
{

    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var Collection<int, MatchlistEntryDto> $historys
     * @SerializedName("history")
     */
    private $historys;

    /**
     * MatchlistDto constructor.
     */
    public function __construct()
    {
        $this->historys = new ArrayCollection();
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
     * @return Collection<int, MatchlistEntryDto>
     */
    public function getHistorys(): Collection
    {
        return $this->historys;
    }

    /**
     * @param MatchlistEntryDto $matchlistEntryDto
     */
    public function addHistory(MatchlistEntryDto $matchlistEntryDto): void
    {
        $this->historys[] = $matchlistEntryDto;
    }

    /**
     * @param MatchlistEntryDto $matchlistEntryDto
     */
    public function removeHistory(MatchlistEntryDto $matchlistEntryDto): void
    {
        $this->historys->removeElement($matchlistEntryDto);
    }
}