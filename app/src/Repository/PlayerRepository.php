<?php

namespace App\Repository;

use App\Entity\Player;
use App\Model\FinderEngine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Player|null find($id, $lockMode = null, $lockVersion = null)
 * @method Player|null findOneBy(array $criteria, array $orderBy = null)
 * @method Player[]    findAll()
 * @method Player[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PlayerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Player::class);
    }

    /**
     * Find Players for which the Player $player can play together. If the ranks are
     * compatible to play together in competitive mode.
     *
     * @param Player $player
     * @return array<Player>
     */
    public function findPlayerRequestersCompatibleRanks(Player $player): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.id <> :id')
            ->andWhere('p.currentRank BETWEEN :minRank AND :maxRank')
            ->andWhere('p.isPlayerRequester = true')
            ->setParameter('id', $player->getId())
            ->setParameter('minRank', $player->getCurrentRank() - FinderEngine::MAX_RANKS_GAP_COMPETITIVE)
            ->setParameter('maxRank', $player->getCurrentRank() + FinderEngine::MAX_RANKS_GAP_COMPETITIVE);

        $query = $qb->getQuery();

        return $query->execute();
    }

    // /**
    //  * @return Player[] Returns an array of Player objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('p.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Player
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
