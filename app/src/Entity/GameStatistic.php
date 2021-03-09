<?php

namespace App\Entity;

use App\Repository\GameStatisticRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=GameStatisticRepository::class)
 */
class GameStatistic
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private int $id;

    /**
     * @ORM\Column(type="string", length=50)
     */
    private string $playedAgent;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $killCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $assistCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $deathCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $score;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $headshotCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $bodyshotCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private int $legshotCounter;

    /**
     * @ORM\ManyToOne(targetEntity=Player::class, inversedBy="gameStatistics")
     * @ORM\JoinColumn(nullable=false)
     */
    private ?Player $player;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private string $matchId;

    /**
     * @ORM\Column(type="bigint")
     */
    private string $playtimeMillis;

    /**
     * @ORM\Column(type="string", length=50)
     */
    private string $queueId;

    /**
     * @ORM\Column(type="bigint")
     */
    private string $gameStartMillis;

    /**
     * @ORM\Column(type="string", length=50)
     */
    private string $season;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $won;

    /**
     * @ORM\Column(type="integer")
     */
    private int $competitiveTier;

    public function getId(): int
    {
        return $this->id;
    }

    public function getPlayedAgent(): string
    {
        return $this->playedAgent;
    }

    public function setPlayedAgent(string $playedAgent): self
    {
        $this->playedAgent = $playedAgent;

        return $this;
    }

    public function getKillCounter(): int
    {
        return $this->killCounter;
    }

    public function setKillCounter(int $killCounter): self
    {
        $this->killCounter = $killCounter;

        return $this;
    }

    public function getAssistCounter(): int
    {
        return $this->assistCounter;
    }

    public function setAssistCounter(int $assistCounter): self
    {
        $this->assistCounter = $assistCounter;

        return $this;
    }

    public function getDeathCounter(): int
    {
        return $this->deathCounter;
    }

    public function setDeathCounter(int $deathCounter): self
    {
        $this->deathCounter = $deathCounter;

        return $this;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function setScore(int $score): self
    {
        $this->score = $score;

        return $this;
    }

    public function getHeadshotCounter(): int
    {
        return $this->headshotCounter;
    }

    public function setHeadshotCounter(int $headshotCounter): self
    {
        $this->headshotCounter = $headshotCounter;

        return $this;
    }

    public function getBodyshotCounter(): int
    {
        return $this->bodyshotCounter;
    }

    public function setBodyshotCounter(int $bodyshotCounter): self
    {
        $this->bodyshotCounter = $bodyshotCounter;

        return $this;
    }

    public function getLegshotCounter(): int
    {
        return $this->legshotCounter;
    }

    public function setLegshotCounter(int $legshotCounter): self
    {
        $this->legshotCounter = $legshotCounter;

        return $this;
    }

    public function getPlayer(): ?Player
    {
        return $this->player;
    }

    public function setPlayer(?Player $player): self
    {
        $this->player = $player;

        return $this;
    }

    public function getMatchId(): string
    {
        return $this->matchId;
    }

    public function setMatchId(string $matchId): self
    {
        $this->matchId = $matchId;

        return $this;
    }

    public function getPlaytimeMillis(): string
    {
        return $this->playtimeMillis;
    }

    public function setPlaytimeMillis(string $playtimeMillis): self
    {
        $this->playtimeMillis = $playtimeMillis;

        return $this;
    }

    public function getQueueId(): string
    {
        return $this->queueId;
    }

    public function setQueueId(string $queueId): self
    {
        $this->queueId = $queueId;

        return $this;
    }

    public function getGameStartMillis(): string
    {
        return $this->gameStartMillis;
    }

    public function setGameStartMillis(string $gameStartMillis): self
    {
        $this->gameStartMillis = $gameStartMillis;

        return $this;
    }

    public function getSeason(): string
    {
        return $this->season;
    }

    public function setSeason(string $season): self
    {
        $this->season = $season;

        return $this;
    }

    public function getWon(): bool
    {
        return $this->won;
    }

    public function setWon(bool $won): self
    {
        $this->won = $won;

        return $this;
    }

    public function getCompetitiveTier(): int
    {
        return $this->competitiveTier;
    }

    public function setCompetitiveTier(int $competitiveTier): self
    {
        $this->competitiveTier = $competitiveTier;

        return $this;
    }
}
