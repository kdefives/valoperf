<?php


namespace App\Dto;

/**
 * Class EconomyDto
 * @package App\Dto
 */
class EconomyDto
{

    /**
     * @var int $loadoutValue
     */
    private $loadoutValue;

    /**
     * @var string $weapon
     */
    private $weapon;

    /**
     * @var string $armor
     */
    private $armor;

    /**
     * @var int $remaining
     */
    private $remaining;

    /**
     * @var int $spent
     */
    private $spent;

    /**
     * @return int
     */
    public function getLoadoutValue(): int
    {
        return $this->loadoutValue;
    }

    /**
     * @param int $loadoutValue
     */
    public function setLoadoutValue(int $loadoutValue): void
    {
        $this->loadoutValue = $loadoutValue;
    }

    /**
     * @return string
     */
    public function getWeapon(): string
    {
        return $this->weapon;
    }

    /**
     * @param string $weapon
     */
    public function setWeapon(string $weapon): void
    {
        $this->weapon = $weapon;
    }

    /**
     * @return string
     */
    public function getArmor(): string
    {
        return $this->armor;
    }

    /**
     * @param string $armor
     */
    public function setArmor(string $armor): void
    {
        $this->armor = $armor;
    }

    /**
     * @return int
     */
    public function getRemaining(): int
    {
        return $this->remaining;
    }

    /**
     * @param int $remaining
     */
    public function setRemaining(int $remaining): void
    {
        $this->remaining = $remaining;
    }

    /**
     * @return int
     */
    public function getSpent(): int
    {
        return $this->spent;
    }

    /**
     * @param int $spent
     */
    public function setSpent(int $spent): void
    {
        $this->spent = $spent;
    }


}