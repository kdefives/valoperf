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
 *
 * @extends ServiceEntityRepository<GameStatistic>
 */
class GameStatisticRepository extends ServiceEntityRepository
{

    const YEAR_WEEK_ALIAS = 'yearWeek'; // Alias use in database SQL requests


    /**
     * GameStatisticRepository constructor.
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GameStatistic::class);
    }

    /**
     * @param Player $player Player used to get stats
     * @param string $queueId Only stats of given queueId will be returned (ie. competitive, unrated...)
     * @param int $searchPeriod Only stats of this period will be returned
     * @param string|null $groupByField Optionnal field to groupBy using $groupByField field.
     * @param bool $groupByPerWeek
     * @return array<array> Return aggregated statistics of $player
     */
    private function findAggregatedStats(
        Player $player,
        string $queueId,
        int $searchPeriod,
        string $groupByField = null,
        bool $groupByPerWeek = false): array
    {
        $playerId = $player->getId();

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
        if($searchPeriod != ShowStatisticsForm::SEARCH_PERIOD['stats.form.period.all'])
        {
            // Calculate search Period in milliseconds
            $currentTimestampMillis = intval(microtime(true) * 1000);
            $searchPeriodMillis = $searchPeriod * 86400000;
            $fromSearchPeriodMillis = $currentTimestampMillis - $searchPeriodMillis;

            $qb->andWhere('gs.gameStartMillis >= :game_start_millis');
            $qb->setParameter('game_start_millis', $fromSearchPeriodMillis);
        }

        // GroupBy - Specific field
        if(!is_null($groupByField))
        {
            $qb->addSelect('gs.'.$groupByField);
            $qb->groupBy('gs.'.$groupByField);
        }

        // GroupBy per week requested (ie. for charts)
        if($groupByPerWeek)
        {
            # Convert timestamp millesec to week-Year number
            $qb->addSelect('YEARWEEK(FROM_UNIXTIME(DIV( gs.gameStartMillis, 1000 ))) as '.GameStatisticRepository::YEAR_WEEK_ALIAS);
            $qb->groupBy(GameStatisticRepository::YEAR_WEEK_ALIAS);
        }

        // OrderBy perWeek if stats perWeek requested
        if($groupByPerWeek)
        {
            $qb->orderBy(GameStatisticRepository::YEAR_WEEK_ALIAS, 'ASC');
        }else {
            $qb->orderBy('matchCount', 'DESC');
        }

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
     * @param Player $player Player used to get stats
     * @param string $groupByField Field to groupBy statistics using $groupByField field.
     * @param string $queueId Only stats of given queueId will be return (ie. competitive, unrated...)
     * @param int $searchPeriod Only stats of given period will be returned
     * @return Collection<string, AggregatedGameStatistic> Each key of collection
     * returned are $groupByField.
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
            $aggregatedGameStat = $this->buildAggregatedGameStatistics($entry);

            $collection->set($entry[$groupByField], $aggregatedGameStat);
        }

        return $collection;
    }

    /**
     * @param Player $player
     * @param string $queueId
     * @param int $searchPeriod
     * @return Collection<int, AggregatedGameStatistic> Return a collection of AggregatedGameStatistic per week number.
     * The week number will be use as key inside collection (ie. 202104).
     */
    public function findGlobalStatsPerWeek(Player $player,
                                           string $queueId,
                                           int $searchPeriod): Collection
    {
        $arrayResult = $this->findAggregatedStats($player, $queueId, $searchPeriod, null, true);

        $collection = new ArrayCollection();

        // Loop all result and fill the collection
        foreach ($arrayResult as $entry)
        {
            $aggregatedGameStat = $this->buildAggregatedGameStatistics($entry);

            $collection->set($entry[GameStatisticRepository::YEAR_WEEK_ALIAS], $aggregatedGameStat);
        }

        return $collection;
    }

    /**
     * @param array<string, string|int> $dataEntry
     * @return AggregatedGameStatistic Return the AggregatedGameStatistic instanciated and filled with data from
     * $dataEntry.
     */
    private function buildAggregatedGameStatistics(array $dataEntry): AggregatedGameStatistic
    {
        $aggregatedGameStat = new AggregatedGameStatistic();

        $aggregatedGameStat->setKillAverage(intval($dataEntry['killAverage']));
        $aggregatedGameStat->setDeathAverage(intval($dataEntry['deathAverage']));
        $aggregatedGameStat->setAssistAverage(intval($dataEntry['assistAverage']));
        $aggregatedGameStat->setScoreAverage(intval($dataEntry['scoreAverage']));
        $aggregatedGameStat->setHeadshotAverage(floatval($dataEntry['headshotAverage']));
        $aggregatedGameStat->setBodyshotAverage(floatval($dataEntry['bodyshotAverage']));
        $aggregatedGameStat->setLegshotAverage(floatval($dataEntry['legshotAverage']));
        $aggregatedGameStat->setMatchCount(intval($dataEntry['matchCount']));
        $aggregatedGameStat->setWinCount(intval($dataEntry['winCount']));

        return $aggregatedGameStat;
    }

    /**
     * Select GameStatistics for which playerId equals $playerId and gameStartMillis is greater than
     * $gameStartMillis.
     *
     * @param int $playerId
     * @param string $gameStartMillis
     * @return array<GameStatistic> Return an array of GameStatistics.
     */
    public function findByPlayerIdWithGameStartMillisGreaterThan(int $playerId, string $gameStartMillis): array
    {
        $qb = $this->createQueryBuilder('gs')
            ->where('gs.player = :player_id')
            ->andWhere('gs.gameStartMillis >= :game_start_millis')
            ->setParameter('player_id', $playerId)
            ->setParameter('game_start_millis', $gameStartMillis);

        $query = $qb->getQuery();

        return $query->execute();
    }

    /**
     * Select GameStatistics for which are playerId value is inside $playerIds list and gameStartMillis is greater than
     * $gameStartMillis.
     *
     * @param array<int> $playerIds
     * @param string $gameStartMillis
     * @return array<GameStatistic> Return an array of GameStatistics.
     */
    public function findByPlayerIdsWithGameStartMillisGreaterThan(array $playerIds, string $gameStartMillis): array
    {
        $qb = $this->createQueryBuilder('gs')
            ->where('gs.player IN (:player_ids)')
            ->andWhere('gs.gameStartMillis >= :game_start_millis')
            ->setParameter('player_ids', $playerIds)
            ->setParameter('game_start_millis', $gameStartMillis);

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
