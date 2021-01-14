<?php

namespace App\Repository;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Form\Model\ShowStatisticsForm;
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
     * @param int $searchPeriod Only stats of this period will be returned
     * @param string|null $groupByField Optionnal field to groupBy using $groupByField field.
     * @return array Return aggregated statistics of $player
     */
    private function findAggregatedStats(
        Player $player,
        string $queueId,
        int $searchPeriod,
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

        // Search Period
        if($searchPeriod != ShowStatisticsForm::SEARCH_PERIOD['Since the beginning of the game'])
        {
            // Calculate search Period in milliseconds
            $currentTimestampMillis = intval(microtime(true) * 1000);
            $searchPeriodMillis = $searchPeriod * 86400000;
            $fromSearchPeriodMillis = $currentTimestampMillis - $searchPeriodMillis;

            $qb->andWhere('gs.gameStartMillis >= :game_start_millis');
            $qb->setParameter('game_start_millis', $fromSearchPeriodMillis);
        }

        // GroupBy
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
     * @param string $queueId Only stats of given queueId will be returned (ie. competitive, unrated...)
     * @param int $searchPeriod Only stats of given period will be returned
     * @return AggregatedGameStatistic|null
     * Return $player global statistics. Null returned if not data found.
     */
    public function findGlobalStats(Player $player,
                                    string $queueId,
                                    int $searchPeriod): ?AggregatedGameStatistic
    {
        $arrayResult = $this->findAggregatedStats($player, $queueId, $searchPeriod);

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
     * @param int $searchPeriod Only stats of given period will be returned
     * @return Collection<AggregatedGameStatistic> Each key of collection returned are $groupByField.
     */
    public function findAggregatedStatsGroupBy(
        Player $player,
        string $groupByField,
        string $queueId,
        int $searchPeriod): Collection
    {
        $arrayResult = $this->findAggregatedStats($player, $queueId, $searchPeriod, $groupByField);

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
