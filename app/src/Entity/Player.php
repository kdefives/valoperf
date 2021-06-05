<?php

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinTable;
use Doctrine\ORM\Mapping\ManyToMany;
use Doctrine\ORM\Mapping\JoinColumn;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @ORM\Entity(repositoryClass=PlayerRepository::class)
 * @ORM\HasLifecycleCallbacks()
 */
class Player implements UserInterface
{
    const RANK_NAMES_PER_ID = array(
        3 => 'Iron 1',
        4 => 'Iron 2',
        5 => 'Iron 3',
        6 => 'Bronze 1',
        7 => 'Bronze 2',
        8 => 'Bronze 3',
        9 => 'Silver 1',
        10 => 'Silver 2',
        11 => 'Silver 3',
        12 => 'Gold 1',
        13 => 'Gold 2',
        14 => 'Gold 3',
        15 => 'Plat 1',
        16 => 'Plat 2',
        17 => 'Plat 3',
        18 => 'Diamond 1',
        19 => 'Diamond 2',
        20 => 'Diamond 3',
        21 => 'Immortal 1',
        22 => 'Immortal 2',
        23 => 'Immortal 3',
        24 => 'Radiant'
    );

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private int $id;

    /**
     * @ORM\Column(type="string", length=255)
     *
     * A gameName could be changed by a player on his Riot account.
     */
    private string $gameName;

    /**
     * @ORM\Column(type="string", length=255)
     *
     * A gameName could be changed by a player on his Riot account.
     */
    private string $tagLine;

    /**
     * @ORM\OneToMany(targetEntity=GameStatistic::class, mappedBy="player", orphanRemoval=true)
     * @var Collection<int, GameStatistic>
     */
    private Collection $gameStatistics;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
     *
     * A PUUID should never change (even if region transfers become a thing for val too)
     */
    private string $puuid;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $isStatsInitialized = false;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $isStatsInitInProgress = false;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $isPlayerRequester = false;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private ?string $mail;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private ?int $currentRank;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $hasMailValidated = false;

    /**
     * @ManyToMany(targetEntity="Player", mappedBy="contactedPlayerRequesters")
     * @var Collection<int, Player>
     *
     * Collection of players who contacted this player (as he was a Player Requester).
     */
    private Collection $playerRequestersContactedMe;

    /**
     * @ManyToMany(targetEntity="Player", inversedBy="playerRequestersContactedMe")
     * @JoinTable(
     *     name="player_requesters_contacted",
     *     joinColumns={@JoinColumn(name="player_id", referencedColumnName="id")},
     *     inverseJoinColumns={@JoinColumn(name="player_requester_user_id", referencedColumnName="id")}
     *     )
     * @var Collection<int, Player>
     *
     * Collection of players (player requesters) contacted.
     */
    private Collection $contactedPlayerRequesters;

    /**
     * @ORM\Column(type="string", length=20, nullable=true)
     */
    private ?string $activeShardRegion;

    /**
     * @ORM\Column(type="boolean")
     */
    private bool $hasPublicStats = false;

    /**
     * @ORM\Column(type="datetime")
     */
    private \DateTimeInterface $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private \DateTimeInterface $updatedAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private \DateTimeInterface $lastLoginAt;

    public function __construct()
    {
        $this->gameStatistics = new ArrayCollection();
        $this->playerRequestersContactedMe = new ArrayCollection();
        $this->contactedPlayerRequesters = new ArrayCollection();
    }

    /**
     * @param string $prop
     * @return mixed
     */
    public function __get(string $prop)
    {
        return $this->$prop;
    }

    public function __isset(string $prop) : bool
    {
        return isset($this->$prop);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getGameName(): string
    {
        return $this->gameName;
    }

    public function setGameName(string $gameName): self
    {
        $this->gameName = $gameName;

        return $this;
    }

    public function getTagLine(): string
    {
        return $this->tagLine;
    }

    public function setTagLine(string $tagLine): self
    {
        $this->tagLine = $tagLine;

        return $this;
    }

    /**
     * @return Collection<int, GameStatistic>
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

    public function getPuuid(): string
    {
        return $this->puuid;
    }

    public function setPuuid(string $puuid): self
    {
        $this->puuid = $puuid;

        return $this;
    }

    public function getIsStatsInitialized(): bool
    {
        return $this->isStatsInitialized;
    }

    public function setIsStatsInitialized(bool $isStatsInitialized): self
    {
        $this->isStatsInitialized = $isStatsInitialized;

        return $this;
    }

    public function getIsStatsInitInProgress(): bool
    {
        return $this->isStatsInitInProgress;
    }

    public function setIsStatsInitInProgress(bool $isStatsInitInProgress): self
    {
        $this->isStatsInitInProgress = $isStatsInitInProgress;

        return $this;
    }

    public function getIsPlayerRequester(): bool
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

    /**
     * @inheritDoc
     */
    public function getRoles(): array
    {
        //$roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @inheritDoc
     */
    public function getPassword(): ?string
    {
        return null;
    }

    /**
     * @inheritDoc
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @inheritDoc
     */
    public function getUsername(): string
    {
        return $this->id.'#'.$this->gameName.'#'.$this->tagLine;
    }

    /**
     * @inheritDoc
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getCurrentRank(): ?int
    {
        return $this->currentRank;
    }

    public function setCurrentRank(?int $currentRank): self
    {
        $this->currentRank = $currentRank;

        return $this;
    }

    /**
     * @return string Return the readable name of the current player rank
     */
    public function getNameCurrentRank(): string
    {
        // Check the name rank exists for the key
        if($this->currentRank !== null &&
            array_key_exists($this->currentRank, Player::RANK_NAMES_PER_ID))
        {
            return Player::RANK_NAMES_PER_ID[$this->currentRank];
        }

        return 'Undefined';
    }

    public function getHasMailValidated(): bool
    {
        return $this->hasMailValidated;
    }

    public function setHasMailValidated(bool $hasMailValidated): self
    {
        $this->hasMailValidated = $hasMailValidated;

        return $this;
    }

    /**
     * @return Collection<int, Player>
     */
    public function getPlayerRequestersContactedMe(): Collection
    {
        return $this->playerRequestersContactedMe;
    }

    public function addPlayerRequestersContactedMe(Player $player): self
    {
        if (!$this->playerRequestersContactedMe->contains($player)) {
            $this->playerRequestersContactedMe[] = $player;
            $player->addContactedPlayerRequesters($this);
        }

        return $this;
    }

    public function removePlayerRequestersContactedMe(Player $player): self
    {
        if ($this->playerRequestersContactedMe->removeElement($player)) {
            // set the owning side to null (unless already changed)
            if ($player->getContactedPlayerRequesters()->contains($this)) {
                $player->removeContactedPlayerRequesters($this);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Player>
     */
    public function getContactedPlayerRequesters(): Collection
    {
        return $this->contactedPlayerRequesters;
    }

    public function addContactedPlayerRequesters(Player $player): self
    {
        if (!$this->contactedPlayerRequesters->contains($player)) {
            $this->contactedPlayerRequesters[] = $player;
            $player->addPlayerRequestersContactedMe($this);
        }

        return $this;
    }

    public function removeContactedPlayerRequesters(Player $player): self
    {
        if ($this->contactedPlayerRequesters->removeElement($player)) {
            // set the owning side to null (unless already changed)
            if ($player->getPlayerRequestersContactedMe()->contains($this)) {
                $player->removePlayerRequestersContactedMe($this);
            }
        }

        return $this;
    }

    public function getActiveShardRegion(): ?string
    {
        return $this->activeShardRegion;
    }

    public function setActiveShardRegion(?string $activeShardRegion): self
    {
        $this->activeShardRegion = $activeShardRegion;

        return $this;
    }

    public function getHasPublicStats(): bool
    {
        return $this->hasPublicStats;
    }

    public function setHasPublicStats(bool $hasPublicStats): self
    {
        $this->hasPublicStats = $hasPublicStats;

        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * @ORM\PrePersist()
     */
    public function setCreatedAt(): self
    {
        $this->createdAt = new \DateTime('now');

        return $this;
    }

    public function getUpdatedAt(): \DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @ORM\PrePersist()
     * @ORM\PreUpdate()
     */
    public function setUpdatedAt(): self
    {
        $this->updatedAt = new \DateTime('now');

        return $this;
    }

    public function getLastLoginAt(): \DateTimeInterface
    {
        return $this->lastLoginAt;
    }

    /**
     * @ORM\PrePersist()
     */
    public function setLastLoginAt(): self
    {
        $this->lastLoginAt = new \DateTime('now');

        return $this;
    }
}
