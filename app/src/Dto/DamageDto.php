<?php


namespace App\Dto;

/**
 * Class DamageDto
 * @package App\Dto
 */
class DamageDto
{

    /**
     * @var string $receiver
     */
    private $receiver;

    /**
     * @var int $damage
     */
    private $damage;

    /**
     * @var int $legshots
     */
    private $legshots;

    /**
     * @var int $bodyshots
     */
    private $bodyshots;

    /**
     * @var int $headshots
     */
    private $headshots;

    /**
     * @return string
     */
    public function getReceiver(): string
    {
        return $this->receiver;
    }

    /**
     * @param string $receiver
     */
    public function setReceiver(string $receiver): void
    {
        $this->receiver = $receiver;
    }

    /**
     * @return int
     */
    public function getDamage(): int
    {
        return $this->damage;
    }

    /**
     * @param int $damage
     */
    public function setDamage(int $damage): void
    {
        $this->damage = $damage;
    }

    /**
     * @return int
     */
    public function getLegshots(): int
    {
        return $this->legshots;
    }

    /**
     * @param int $legshots
     */
    public function setLegshots(int $legshots): void
    {
        $this->legshots = $legshots;
    }

    /**
     * @return int
     */
    public function getBodyshots(): int
    {
        return $this->bodyshots;
    }

    /**
     * @param int $bodyshots
     */
    public function setBodyshots(int $bodyshots): void
    {
        $this->bodyshots = $bodyshots;
    }

    /**
     * @return int
     */
    public function getHeadshots(): int
    {
        return $this->headshots;
    }

    /**
     * @param int $headshots
     */
    public function setHeadshots(int $headshots): void
    {
        $this->headshots = $headshots;
    }
}