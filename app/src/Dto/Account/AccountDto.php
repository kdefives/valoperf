<?php


namespace App\Dto\Account;

/**
 * Class AccountDto
 * @package App\Dto\Account
 */
class AccountDto
{
    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var string $gameName
     */
    private $gameName;

    /**
     * @var string $tagLine
     */
    private $tagLine;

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
    public function getGameName(): string
    {
        return $this->gameName;
    }

    /**
     * @param string $gameName
     */
    public function setGameName(string $gameName): void
    {
        $this->gameName = $gameName;
    }

    /**
     * @return string
     */
    public function getTagLine(): string
    {
        return $this->tagLine;
    }

    /**
     * @param string $tagLine
     */
    public function setTagLine(string $tagLine): void
    {
        $this->tagLine = $tagLine;
    }


}