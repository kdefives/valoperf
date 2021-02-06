<?php


namespace App\Dto;

/**
 * Class PlayerDto
 * @package App\Dto
 */
class PlayerDto
{
    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var string $teamId
     */
    private $teamId;

    /**
     * @var string $partyId
     */
    private $partyId;

    /**
     * Can be null in case of spectators.
     *
     * @var string|null $characterId
     */
    private $characterId;

    /**
     * Can be null in case of spectators.
     *
     * @var PlayerStatsDto|null $stats
     */
    private $stats;

    /**
     * @var int $competitiveTier
     */
    private $competitiveTier;

    /**
     * @var string $playerCard
     */
    private $playerCard;

    /**
     * @var string $playerTitle
     */
    private $playerTitle;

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
     * @return string
     */
    public function getTeamId(): string
    {
        return $this->teamId;
    }

    /**
     * @param string $teamId
     */
    public function setTeamId(string $teamId): void
    {
        $this->teamId = $teamId;
    }

    /**
     * @return string
     */
    public function getPartyId(): string
    {
        return $this->partyId;
    }

    /**
     * @param string $partyId
     */
    public function setPartyId(string $partyId): void
    {
        $this->partyId = $partyId;
    }

    /**
     * @return string|null
     */
    public function getCharacterId(): ?string
    {
        return $this->characterId;
    }

    /**
     * @param string|null $characterId
     */
    public function setCharacterId(?string $characterId): void
    {
        $this->characterId = $characterId;
    }

    /**
     * @return PlayerStatsDto|null
     */
    public function getStats(): ?PlayerStatsDto
    {
        return $this->stats;
    }

    /**
     * @param PlayerStatsDto|null $stats
     */
    public function setStats(?PlayerStatsDto $stats): void
    {
        $this->stats = $stats;
    }

    /**
     * @return int
     */
    public function getCompetitiveTier(): int
    {
        return $this->competitiveTier;
    }

    /**
     * @param int $competitiveTier
     */
    public function setCompetitiveTier(int $competitiveTier): void
    {
        $this->competitiveTier = $competitiveTier;
    }

    /**
     * @return string
     */
    public function getPlayerCard(): string
    {
        return $this->playerCard;
    }

    /**
     * @param string $playerCard
     */
    public function setPlayerCard(string $playerCard): void
    {
        $this->playerCard = $playerCard;
    }

    /**
     * @return string
     */
    public function getPlayerTitle(): string
    {
        return $this->playerTitle;
    }

    /**
     * @param string $playerTitle
     */
    public function setPlayerTitle(string $playerTitle): void
    {
        $this->playerTitle = $playerTitle;
    }
}