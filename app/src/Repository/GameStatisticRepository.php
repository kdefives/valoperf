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
     * @param string $queueId Only stats of given queueId will be returned (ie. competitive, unrated...)
     * @param string|null $groupByField Optionnal field to groupBy using $groupByField field.
     * @return array Return aggregated statistics of $player
     */
    private function findAggregatedStats(
        Player $player,
        string $queueId,
        string $groupByField = null): array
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
            ->addSelect("COUNT('*') as matchCount")
            ->addSelect('SUM(gs.won) as winCount')
            ->where('gs.player = :player_id')
            ->andWhere('gs.queueId = :queue_id')
            ->setParameter('player_id', $playerId)
            ->setParameter('queue_id', $queueId);

        if(!is_null($groupByField))
        {
            $qb->addSelect('gs.'.$groupByField);
            $qb->groupBy('gs.'.$groupByField);
        }

        $qb->orderBy('matchCount', 'DESC');

        $query = $qb->getQuery();

        return $query->execute();
    }

    /**
     * @param Player $player
     * @param string $queueId Only stats of given queueId will be return (ie. competitive, unrated...)
     * @return AggregatedGameStatistic|null
     * Return $player global statistics. Null returned if not data found.
     */
    public function findGlobalStats(Player $player, string $queueId): ?AggregatedGameStatistic
    {
        $arrayResult = $this->findAggregatedStats($player, $queueId);

        // Return null if no data found
        if($arrayResult[0]['matchCount'] == 0)
        {
            return null;
        }

        $aggregatedGameStat = new AggregatedGameStatistic();
        $aggregatedGameStat->setKillAverage($arrayResult[0]['killAverage']);
        $aggregatedGameStat->setDeathAverage($arrayResult[0]['deathAverage']);
        $aggregatedGameStat->setAssistAverage($arrayResult[0]['assistAverage']);
        $aggregatedGameStat->setScoreAverage($arrayResult[0]['scoreAverage']);
        $aggregatedGameStat->setHeadshotAverage($arrayResult[0]['headshotAverage']);
        $aggregatedGameStat->setBodyshotAverage($arrayResult[0]['bodyshotAverage']);
        $aggregatedGameStat->setLegshotAverage($arrayResult[0]['legshotAverage']);
        $aggregatedGameStat->setMatchCount($arrayResult[0]['matchCount']);
        $aggregatedGameStat->setWinCount($arrayResult[0]['winCount']);

        return $aggregatedGameStat;
    }

    /**
     * @param Player $player
     * @param string $groupByField Field to groupBy statistics using $groupByField field.
     * @param string $queueId Only stats of given queueId will be return (ie. competitive, unrated...)
     * @return Collection<AggregatedGameStatistic> Each key of collection returned are $groupByField.
     */
    public function findAggregatedStatsGroupBy(
        Player $player,
        string $groupByField,
        string $queueId): Collection
    {
        $arrayResult = $this->findAggregatedStats($player, $queueId, $groupByField);

        $collection = new ArrayCollection();

        // Loop all result and fill the collection
        foreach ($arrayResult as $entry)
        {
            $aggregatedGameStat = new AggregatedGameStatistic();
            $aggregatedGameStat->setKillAverage($entry['killAverage']);
            $aggregatedGameStat->setDeathAverage($entry['deathAverage']);
            $aggregatedGameStat->setAssistAverage($entry['assistAverage']);
            $aggregatedGameStat->setScoreAverage($entry['scoreAverage']);
            $aggregatedGameStat->setHeadshotAverage($entry['headshotAverage']);
            $aggregatedGameStat->setBodyshotAverage($entry['bodyshotAverage']);
            $aggregatedGameStat->setLegshotAverage($entry['legshotAverage']);
            $aggregatedGameStat->setMatchCount($entry['matchCount']);
            $aggregatedGameStat->setWinCount($entry['winCount']);

            $collection->set($entry[$groupByField], $aggregatedGameStat);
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
