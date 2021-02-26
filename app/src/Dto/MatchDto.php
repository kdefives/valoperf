<?php


namespace App\Dto;


use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class MatchDto
 * @package App\Dto
 */
class MatchDto
{

    /**
     * @var MatchInfoDto $matchInfo
     */
    private $matchInfo;

    /**
     * @var Collection<int, PlayerDto> $players
     */
    private $players;

    /**
     * @var Collection<int, TeamDto> $teams
     */
    private $teams;

    /**
     * @var Collection<int, RoundResultDto> $roundResults
     */
    private $roundResults;

    /**
     * MatchDto constructor.
     */
    public function __construct()
    {
        $this->players = new ArrayCollection();
        $this->teams = new ArrayCollection();
        $this->roundResults = new ArrayCollection();
    }

    /**
     * @return MatchInfoDto
     */
    public function getMatchInfo(): MatchInfoDto
    {
        return $this->matchInfo;
    }

    /**
     * @param MatchInfoDto $matchInfo
     */
    public function setMatchInfo(MatchInfoDto $matchInfo): void
    {
        $this->matchInfo = $matchInfo;
    }

    /**
     * @return Collection<int, PlayerDto>
     */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    /**
     * @param PlayerDto $player
     */
    public function addPlayer(PlayerDto $player): void
    {
        $this->players[] = $player;
    }

    /**
     * @param PlayerDto $player
     */
    public function removePlayer(PlayerDto $player): void
    {
        $this->players->removeElement($player);
    }

    /**
     * @return Collection<int, TeamDto>
     */
    public function getTeams(): Collection
    {
        return $this->teams;
    }

    /**
     * @param TeamDto $team
     */
    public function addTeam(TeamDto $team): void
    {
        $this->teams[] = $team;
    }

    /**
     * @param TeamDto $team
     */
    public function removeTeam(TeamDto $team): void
    {
        $this->teams->removeElement($team);
    }

    /**
     * @return Collection<int, RoundResultDto>
     */
    public function getRoundResults(): Collection
    {
        return $this->roundResults;
    }

    /**
     * @param RoundResultDto $roundResult
     */
    public function addRoundResult(RoundResultDto $roundResult): void
    {
        $this->roundResults[] = $roundResult;
    }

    /**
     * @param RoundResultDto $roundResult
     */
    public function removeRoundResult(RoundResultDto $roundResult): void
    {
        $this->roundResults->removeElement($roundResult);
    }
}