<?php


namespace App\Dto;


use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * Class ContentDto
 * @package App\Dto
 */
class ContentDto
{
    /**
     * @var string $version
     */
    private $version;

    /**
     * @var Collection<ContentItemDto> $characters
     */
    private $characters;

    /**
     * ContentDto constructor.
     */
    public function __construct()
    {
        $this->characters = new ArrayCollection();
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
}