<?php

namespace App\Repository;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Model\AggregatedGameStatistic;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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
    private function findAggregatedStats(Player $player, string $groupByField = null): array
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
            ->addSelect('AVG(gs.headshotCounter) as headshotAverage')
            ->addSelect('AVG(gs.bodyshotCounter) as bodyshotAverage')
            ->addSelect('AVG(gs.legshotCounter) as legshotAverage')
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

    /**
     * @param Player $player
     * @return AggregatedGameStatistic
     * Return $player global statistics.
     */
    public function findGlobalStats(Player $player): AggregatedGameStatistic
    {
        $arrayResult = $this->findAggregatedStats($player);

        $aggredatedGameStat = new AggregatedGameStatistic();
        $aggredatedGameStat->setKillAverage($arrayResult[0]['killAverage']);
        $aggredatedGameStat->setDeathAverage($arrayResult[0]['deathAverage']);
        $aggredatedGameStat->setAssistAverage($arrayResult[0]['assistAverage']);
        $aggredatedGameStat->setScoreAverage($arrayResult[0]['scoreAverage']);
        $aggredatedGameStat->setHeadshotAverage($arrayResult[0]['headshotAverage']);
        $aggredatedGameStat->setBodyshotAverage($arrayResult[0]['bodyshotAverage']);
        $aggredatedGameStat->setLegshotAverage($arrayResult[0]['legshotAverage']);

        return $aggredatedGameStat;
    }

    /**
     * @param Player $player
     * @param string $groupByField Field to groupBy statistics using $groupByField field.
     * @return Collection<AggregatedGameStatistic> Each key of collection returned are $groupByField.
     */
    public function findAggregatedStatsGroupBy(Player $player, string $groupByField): Collection
    {
        $arrayResult = $this->findAggregatedStats($player, $groupByField);

        $collection = new ArrayCollection();

        // Loop all result and fill the collection
        foreach ($arrayResult as $entry)
        {
            $aggredatedGameStat = new AggregatedGameStatistic();
            $aggredatedGameStat->setKillAverage($entry['killAverage']);
            $aggredatedGameStat->setDeathAverage($entry['deathAverage']);
            $aggredatedGameStat->setAssistAverage($entry['assistAverage']);
            $aggredatedGameStat->setScoreAverage($entry['scoreAverage']);
            $aggredatedGameStat->setHeadshotAverage($entry['headshotAverage']);
            $aggredatedGameStat->setBodyshotAverage($entry['bodyshotAverage']);
            $aggredatedGameStat->setLegshotAverage($entry['legshotAverage']);

            $collection->set($entry[$groupByField], $aggredatedGameStat);
        }

        return $collection;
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
