<?php


namespace App\Service;

use App\Entity\Player;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Class FinderService
 * @package App\Service
 */
class FinderService
{
    /**
     * @var EntityManager $em
     */
    private $em;

    /**
     * FinderService constructor.
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * This function is the Finder engine in order to find the best mates.
     *
     * NOTE: For the moment this function analyze only players ranks.
     *
     * @param Player $player Player that will be used as "input" to found other players.
     * @return array Return an array of compatible Players identified
     * as "playerRequester". Array could be empty if not compatiblePlayer found.
     */
    public function getBestPlayerRequesterMatching(Player $player): array
    {
        // No matching can be found because no rank can be compared
        if($player->getCurrentRank() === null)
        {
            return array();
        }

        /** @var PlayerRepository $playerRepository */
        $playerRepository = $this->em->getRepository(Player::class);

        return $playerRepository->findPlayerRequestersCompatibleRanks($player);
    }

    /**
     * @param Player $player Player for which we will check if $recommendedPlayerToCheck is really
     * a recommended player for him.
     * @param Player $recommendedPlayerToCheck
     * @return bool Return true if the $recommendedPlayerToCheck is a really a recommended player
     * return by the Finder engine.
     */
    public function isRecommendedPlayerConfirmed(
        Player $player,
        Player $recommendedPlayerToCheck): bool
    {
        $recommendedPlayers = $this->getBestPlayerRequesterMatching($player);

        /** @var Player $recommendedPlayer */
        foreach ($recommendedPlayers as $recommendedPlayer)
        {
            // Return true if the player is really recommended for the $player
            if($recommendedPlayer->getId() == $recommendedPlayerToCheck->getId())
            {
                return true;
            }
        }

        return false;
    }
}