<?php

namespace App\Repository;

use App\Entity\GameStatistic;
use App\Entity\Player;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method GameStatistic|null find($id, $lockMode = null, $lockVersion = null)
 * @method GameStatistic|null findOneBy(array $criteria, array $orderBy = null)
 * @method GameStatistic[]    findAll()
 * @method GameStatistic[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GameStatisticRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GameStatistic::class);
    }

    /**
     * @param Player $player
     * @param string|null $groupByField Optionnal field to groupBy using $groupByField field.
     * @return array Return aggregated statistics of $player
     */
    public function findAggregatedStatsByPlayer(Player $player, string $groupByField = null): array
    {
        // @TODO: To be replaced later...
        //$playerId = $player->getId();
        $playerId = 1;

        // automatically knows to select GameStatistic
        // the "gs" is an alias you'll use in the rest of the query
        $qb = $this->createQueryBuilder('gs')
            ->select('AVG(gs.killCounter) as killAverage')
            ->addSelect('AVG(gs.deathCounter) as deathAverage')
            ->addSelect('AVG(gs.assistCounter) as assistAverage')
            ->addSelect('AVG(gs.score) as scoreAverage')
            ->addSelect('SUM(gs.headshotCounter) as totalHeadshot')
            ->addSelect('SUM(gs.bodyshotCounter) as totalBodyshot')
            ->addSelect('SUM(gs.legshotCounter) as totalLegshot')
            ->where('gs.player = :player_id')
            ->setParameter('player_id', $playerId);

        if(!is_null($groupByField))
        {
            $qb->addSelect('gs.'.$groupByField);
            $qb->groupBy('gs.'.$groupByField);
        }

        $query = $qb->getQuery();

        return $query->execute();
    }

    // /**
    //  * @return GameStatistic[] Returns an array of GameStatistic objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('g.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?GameStatistic
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
