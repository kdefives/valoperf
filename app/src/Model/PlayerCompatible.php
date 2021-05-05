<?php

namespace App\Model;

use App\Entity\Player;

/**
 * Class PlayerCompatible
 * @package App\Model
 *
 * Representation of a player which is compatible with another player. Use with the Mate Finder feature.
 */
class PlayerCompatible extends Player
{

    private int $relevance;

    /**
     * @return int
     */
    public function getRelevance(): int
    {
        return $this->relevance;
    }

    /**
     * @param int $relevance
     */
    public function setRelevance(int $relevance): void
    {
        $this->relevance = $relevance;
    }
}
