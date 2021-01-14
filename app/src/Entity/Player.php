<?php

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=PlayerRepository::class)
 */
class Player
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $gameName;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $tagLine;

    /**
     * @ORM\OneToMany(targetEntity=GameStatistic::class, mappedBy="player", orphanRemoval=true)
     */
    private $gameStatistics;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $puuid;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isStatsInitialized;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isStatsInitInProgress;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isPlayerRequester;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $mail;

    public function __construct()
    {
        $this->gameStatistics = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGameName(): ?string
    {
        return $this->gameName;
    }

    public function setGameName(string $gameName): self
    {
        $this->gameName = $gameName;

        return $this;
    }

    public function getTagLine(): ?string
    {
        return $this->tagLine;
    }

    public function setTagLine(string $tagLine): self
    {
        $this->tagLine = $tagLine;

        return $this;
    }

    /**
     * @return Collection|GameStatistic[]
     */
    public function getGameStatistics(): Collection
    {
        return $this->gameStatistics;
    }

    public function addGameStatistic(GameStatistic $gameStatistic): self
    {
        if (!$this->gameStatistics->contains($gameStatistic)) {
            $this->gameStatistics[] = $gameStatistic;
            $gameStatistic->setPlayer($this);
        }

        return $this;
    }

    public function removeGameStatistic(GameStatistic $gameStatistic): self
    {
        if ($this->gameStatistics->removeElement($gameStatistic)) {
            // set the owning side to null (unless already changed)
            if ($gameStatistic->getPlayer() === $this) {
                $gameStatistic->setPlayer(null);
            }
        }

        return $this;
    }

    public function getPuuid(): ?string
    {
        return $this->puuid;
    }

    public function setPuuid(string $puuid): self
    {
        $this->puuid = $puuid;

        return $this;
    }

    public function getIsStatsInitialized(): ?bool
    {
        return $this->isStatsInitialized;
    }

    public function setIsStatsInitialized(bool $isStatsInitialized): self
    {
        $this->isStatsInitialized = $isStatsInitialized;

        return $this;
    }

    public function getIsStatsInitInProgress(): ?bool
    {
        return $this->isStatsInitInProgress;
    }

    public function setIsStatsInitInProgress(bool $isStatsInitInProgress): self
    {
        $this->isStatsInitInProgress = $isStatsInitInProgress;

        return $this;
    }

    public function getIsPlayerRequester(): ?bool
    {
        return $this->isPlayerRequester;
    }

    public function setIsPlayerRequester(bool $isPlayerRequester): self
    {
        $this->isPlayerRequester = $isPlayerRequester;

        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(?string $mail): self
    {
        $this->mail = $mail;

        return $this;
    }
}
