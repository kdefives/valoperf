<?php


namespace App\Dto\Account;

/**
 * Class ActiveShardDto
 * @package App\Dto\Account
 */
class ActiveShardDto
{
    private string $puuid;

    private string $game;

    /**
     * @var string Active region
     */
    private string $activeShard;

    /**
     * @return string
     */
    public function getPuuid(): string
    {
        return $this->puuid;
    }

    /**
     * @param string $puuid
     */
    public function setPuuid(string $puuid): void
    {
        $this->puuid = $puuid;
    }

    /**
     * @return string
     */
    public function getGame(): string
    {
        return $this->game;
    }

    /**
     * @param string $game
     */
    public function setGame(string $game): void
    {
        $this->game = $game;
    }

    /**
     * @return string
     */
    public function getActiveShard(): string
    {
        return $this->activeShard;
    }

    /**
     * @param string $activeShard
     */
    public function setActiveShard(string $activeShard): void
    {
        $this->activeShard = $activeShard;
    }
}