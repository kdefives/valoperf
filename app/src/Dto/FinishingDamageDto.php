<?php


namespace App\Dto;

/**
 * Class FinishingDamageDto
 * @package App\Dto
 */
class FinishingDamageDto
{
    /**
     * @var string $damageType
     */
    private $damageType;

    /**
     * @var string $damageItem
     */
    private $damageItem;

    /**
     * @var bool $isSecondaryFireMode
     */
    private $isSecondaryFireMode;

    /**
     * @return string
     */
    public function getDamageType(): string
    {
        return $this->damageType;
    }

    /**
     * @param string $damageType
     */
    public function setDamageType(string $damageType): void
    {
        $this->damageType = $damageType;
    }

    /**
     * @return string
     */
    public function getDamageItem(): string
    {
        return $this->damageItem;
    }

    /**
     * @param string $damageItem
     */
    public function setDamageItem(string $damageItem): void
    {
        $this->damageItem = $damageItem;
    }

    /**
     * @return bool
     */
    public function isSecondaryFireMode(): bool
    {
        return $this->isSecondaryFireMode;
    }

    /**
     * @param bool $isSecondaryFireMode
     */
    public function setIsSecondaryFireMode(bool $isSecondaryFireMode): void
    {
        $this->isSecondaryFireMode = $isSecondaryFireMode;
    }
}