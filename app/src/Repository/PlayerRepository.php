<?php

namespace App\Repository;

use App\Entity\Player;
use App\Model\FinderEngine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Player|null find($id, $lockMode = null, $lockVersion = null)
 * @method Player|null findOneBy(array $criteria, array $orderBy = null)
 * @method Player[]    findAll()
 * @method Player[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 *
 * @extends ServiceEntityRepository<Player>
 */
class PlayerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Player::class);
    }

    /**
     * Find Players for which the Player $player can play together. If the ranks and the shard region are
     * compatible to play together in competitive mode.
     *
     * @param Player $player
     * @return array<Player>
     */
    public function findPlayerRequestersCompatibleRanksAndShardRegion(Player $player): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.id <> :id')
            ->andWhere('p.currentRank BETWEEN :minRank AND :maxRank')
            ->andWhere('p.isPlayerRequester = true')
            ->andWhere('p.activeShardRegion = :activeShardRegion')
            ->setParameter('id', $player->getId())
            ->setParameter('minRank', $player->getCurrentRank() - FinderEngine::MAX_RANKS_GAP_COMPETITIVE)
            ->setParameter('maxRank', $player->getCurrentRank() + FinderEngine::MAX_RANKS_GAP_COMPETITIVE)
            ->setParameter('activeShardRegion', $player->getActiveShardRegion())
        ;

        $query = $qb->getQuery();

        return $query->execute();
    }

    /**
     * @return int|mixed|string Return the total number of players with stats initialized flag set to true.
     */
    public function getCountTotalPlayersWithStatsInitialized()
    {
        $qb = $this->createQueryBuilder('p');

        $qb->select('count(p.id)')
            ->where($qb->expr()->eq('p.isStatsInitialized', ':is_stats_initialized'))
            ->setParameter('is_stats_initialized', true)
        ;

        try {
            return $qb->getQuery()->getSingleScalarResult();
        } catch (NoResultException | NonUniqueResultException $e) {
            return 0;
        }
    }

    /**
     * @param int $minimumId
     * @param int $limit
     * @return Player[] Return the array containing X player for which X = $limit. We used $minimumId with orderBy
     * Id in order to not use OFFSET for better performances.
     */
    public function findPlayersWithLimitOffsetForBatchProcessingOrderById(int $minimumId, int $limit): array
    {
        $qb = $this->createQueryBuilder('p');

        return $qb->andWhere($qb->expr()->eq('p.isStatsInitialized', ':is_stats_initialized'))
            ->andWhere('p.id >= :minimum_id')
            ->setParameter('minimum_id', $minimumId)
            ->setParameter('is_stats_initialized', true)
            ->orderBy('p.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult()
            ;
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
