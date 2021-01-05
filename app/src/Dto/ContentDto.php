<?php


namespace App\Dto;


use App\Dto\ValContent\ActDto;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class ContentDto
 * @package App\Dto
 */
class ContentDto
{
    /**
     * @var string
     */
    private $version;

    /**
     * @var Collection<ContentItemDto>
     */
    private $characters;

    /**
     * @var Collection<ActDto>
     */
    private $acts;

    /**
     * ContentDto constructor.
     */
    public function __construct()
    {
        $this->characters = new ArrayCollection();
        $this->acts = new ArrayCollection();
    }

    /**
     * @return string
     */
    public function getVersion(): string
    {
        return $this->version;
    }

    /**
     * @param string $version
     */
    public function setVersion(string $version): void
    {
        $this->version = $version;
    }

    /**
     * @return Collection<ContentItemDto>
     */
    public function getCharacters(): Collection
    {
        return $this->characters;
    }

    /**
     * @param ContentItemDto $character
     */
    public function addCharacter(ContentItemDto $character): void
    {
        $this->characters[] = $character;
    }

    /**
     * @param ContentItemDto $character
     */
    public function removeCharacter(ContentItemDto $character): void
    {
        $this->characters->removeElement($character);
    }

    /**
     * @return Collection<ActDto>
     */
    public function getActs(): Collection
    {
        return $this->acts;
    }

    /**
     * @param ActDto $act
     */
    public function addAct(ActDto $act): void
    {
        $this->acts[] = $act;
    }

    /**
     * @param ActDto $act
     */
    public function removeAct(ActDto $act): void
    {
        $this->acts->removeElement($act);
    }
}