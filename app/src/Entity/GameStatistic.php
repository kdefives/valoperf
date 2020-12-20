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
    private $headshotRate;

    /**
     * @ORM\Column(type="smallint")
     */
    private $bodyshotRate;

    /**
     * @ORM\Column(type="smallint")
     */
    private $legshotRate;

    /**
     * @ORM\ManyToOne(targetEntity=Player::class, inversedBy="gameStatistics")
     * @ORM\JoinColumn(nullable=false)
     */
    private $player;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $matchId;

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

    public function getHeadshotRate(): ?int
    {
        return $this->headshotRate;
    }

    public function setHeadshotRate(int $headshotRate): self
    {
        $this->headshotRate = $headshotRate;

        return $this;
    }

    public function getBodyshotRate(): ?int
    {
        return $this->bodyshotRate;
    }

    public function setBodyshotRate(int $bodyshotRate): self
    {
        $this->bodyshotRate = $bodyshotRate;

        return $this;
    }

    public function getLegshotRate(): ?int
    {
        return $this->legshotRate;
    }

    public function setLegshotRate(int $legshotRate): self
    {
        $this->legshotRate = $legshotRate;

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
}
