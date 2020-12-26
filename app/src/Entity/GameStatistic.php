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
    private $id;

    /**
     * @ORM\Column(type="string", length=50)
     */
    private $playedAgent;

    /**
     * @ORM\Column(type="smallint")
     */
    private $killCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private $assistCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private $deathCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private $score;

    /**
     * @ORM\Column(type="smallint")
     */
    private $headshotCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private $bodyshotCounter;

    /**
     * @ORM\Column(type="smallint")
     */
    private $legshotCounter;

    /**
     * @ORM\ManyToOne(targetEntity=Player::class, inversedBy="gameStatistics")
     * @ORM\JoinColumn(nullable=false)
     */
    private $player;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $matchId;

    /**
     * @ORM\Column(type="integer")
     */
    private $playtimeMillis;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayedAgent(): ?string
    {
        return $this->playedAgent;
    }

    public function setPlayedAgent(string $playedAgent): self
    {
        $this->playedAgent = $playedAgent;

        return $this;
    }

    public function getKillCounter(): ?int
    {
        return $this->killCounter;
    }

    public function setKillCounter(int $killCounter): self
    {
        $this->killCounter = $killCounter;

        return $this;
    }

    public function getAssistCounter(): ?int
    {
        return $this->assistCounter;
    }

    public function setAssistCounter(int $assistCounter): self
    {
        $this->assistCounter = $assistCounter;

        return $this;
    }

    public function getDeathCounter(): ?int
    {
        return $this->deathCounter;
    }

    public function setDeathCounter(int $deathCounter): self
    {
        $this->deathCounter = $deathCounter;

        return $this;
    }

    public function getScore(): ?int
    {
        return $this->score;
    }

    public function setScore(int $score): self
    {
        $this->score = $score;

        return $this;
    }

    public function getHeadshotCounter(): ?int
    {
        return $this->headshotCounter;
    }

    public function setHeadshotCounter(int $headshotCounter): self
    {
        $this->headshotCounter = $headshotCounter;

        return $this;
    }

    public function getBodyshotCounter(): ?int
    {
        return $this->bodyshotCounter;
    }

    public function setBodyshotCounter(int $bodyshotCounter): self
    {
        $this->bodyshotCounter = $bodyshotCounter;

        return $this;
    }

    public function getLegshotCounter(): ?int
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

    public function getMatchId(): ?string
    {
        return $this->matchId;
    }

    public function setMatchId(string $matchId): self
    {
        $this->matchId = $matchId;

        return $this;
    }

    public function getPlaytimeMillis(): ?int
    {
        return $this->playtimeMillis;
    }

    public function setPlaytimeMillis(int $playtimeMillis): self
    {
        $this->playtimeMillis = $playtimeMillis;

        return $this;
    }
}
