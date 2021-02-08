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
     * ad "playerRequester". Array could be empty if not compatiblePlayer found.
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
}