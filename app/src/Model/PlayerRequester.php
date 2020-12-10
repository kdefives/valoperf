<?php


namespace App\Model;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class PlayerRequester
 * @package App\Model
 */
class PlayerRequester
{
    /**
     * @var string $mail
     * @Assert\NotBlank
     * @Assert\Email
     */
    private $mail;

    /**
     * @var string $mailConfirmation
     * @Assert\NotBlank
     * @Assert\Email
     */
    private $mailConfirmation;

    /**
     * @var string|null $username
     */
    private $username;

    /**
     * @var string|null $rank
     */
    private $rank;

    /**
     * @var int|null $relevance
     */
    private $relevance;

    /**
     * @var string|null $mainAgent1
     */
    private $mainAgent1;

    /**
     * @var string|null $mainAgent2
     */
    private $mainAgent2;

    /**
     * @var string|null $mainAgent2
     */
    private $mainAgent3;

    /**
     * @return string
     */
    public function getMail(): string
    {
        return $this->mail;
    }

    /**
     * @param string $mail
     */
    public function setMail(string $mail): void
    {
        $this->mail = $mail;
    }

    /**
     * @return string
     */
    public function getMailConfirmation(): string
    {
        return $this->mailConfirmation;
    }

    /**
     * @param string $mailConfirmation
     */
    public function setMailConfirmation(string $mailConfirmation): void
    {
        $this->mailConfirmation = $mailConfirmation;
    }

    /**
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @param string|null $username
     */
    public function setUsername(?string $username): void
    {
        $this->username = $username;
    }

    /**
     * @return string|null
     */
    public function getRank(): ?string
    {
        return $this->rank;
    }

    /**
     * @param string|null $rank
     */
    public function setRank(?string $rank): void
    {
        $this->rank = $rank;
    }

    /**
     * @return string|null
     */
    public function getMainAgent1(): ?string
    {
        return $this->mainAgent1;
    }

    /**
     * @param string|null $mainAgent1
     */
    public function setMainAgent1(?string $mainAgent1): void
    {
        $this->mainAgent1 = $mainAgent1;
    }

    /**
     * @return string|null
     */
    public function getMainAgent2(): ?string
    {
        return $this->mainAgent2;
    }

    /**
     * @param string|null $mainAgent2
     */
    public function setMainAgent2(?string $mainAgent2): void
    {
        $this->mainAgent2 = $mainAgent2;
    }

    /**
     * @return string|null
     */
    public function getMainAgent3(): ?string
    {
        return $this->mainAgent3;
    }

    /**
     * @param string|null $mainAgent3
     */
    public function setMainAgent3(?string $mainAgent3): void
    {
        $this->mainAgent3 = $mainAgent3;
    }

    /**
     * @return int|null
     */
    public function getRelevance(): ?int
    {
        return $this->relevance;
    }

    /**
     * @param int|null $relevance
     */
    public function setRelevance(?int $relevance): void
    {
        $this->relevance = $relevance;
    }


}