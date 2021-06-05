<?php

namespace App\Repository;

use App\Entity\GameStatistic;
use App\Entity\Player;
use App\Model\AggregatedGameStatistic;
use DateTime;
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

    // Alias use in database SQL requests
    const YEAR_WEEK_ALIAS = 'yearWeek';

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
     * @param DateTime $searchStartAt Only stats after this date will be returned
     * @param DateTime $searchEndAt Only stats before this date will be returned
     * @param string|null $groupByField Optionnal field to groupBy using $groupByField field.
     * @param bool $groupByPerWeek
     * @return array<array> Return aggregated statistics of $player
     */
    private function findAggregatedStatsByWeek(
        Player $player,
        string $queueId,
        DateTime $searchStartAt,
        DateTime $searchEndAt,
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

        // Convert date to timestamp in millisecond
        $searchStartAtMillis = $searchStartAt->getTimestamp() * 1000;
        $searchEndAtMillis = ($searchEndAt->getTimestamp()+86400) * 1000;

        $qb->andWhere('gs.gameStartMillis >= :search_start_at');
        $qb->andWhere('gs.gameStartMillis < :search_end_at');
        $qb->setParameter('search_start_at', $searchStartAtMillis);
        $qb->setParameter('search_end_at', $searchEndAtMillis);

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
        if($groupByPerWeek) {
            $qb -> orderBy(GameStatisticRepository::YEAR_WEEK_ALIAS, 'ASC');
        } else {
            $qb->orderBy('matchCount', 'DESC');
        }

        $query = $qb->getQuery();

        return $query->execute();
    }

    /**
     * @param Player $player
     * @param string $queueId Only stats of given queueId will be returned (ie. competitive, unrated...)
     * @param DateTime $searchStartAt Only stats after this date will be returned
     * @param DateTime $searchEndAt Only stats before this date will be returned
     * @return AggregatedGameStatistic|null
     * Return $player global statistics. Null returned if not data found.
     */
    public function findGlobalStatsByWeek(Player $player,
                                            string $queueId,
                                            DateTime $searchStartAt,
                                            DateTime $searchEndAt): ?AggregatedGameStatistic
    {

        $arrayResult = $this->findAggregatedStatsByWeek($player, $queueId, $searchStartAt, $searchEndAt);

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
     * @param DateTime $searchStartAt Only stats after this date will be returned
     * @param DateTime $searchEndAt Only stats before this date will be returned
     * @return Collection<string, AggregatedGameStatistic> Each key of collection
     * returned are $groupByField.
     */
    public function findAggregatedStatsByWeekGroupBy(Player $player,
                                                     string $groupByField,
                                                     string $queueId,
                                                     DateTime $searchStartAt,
                                                     DateTime $searchEndAt): Collection
    {

        $arrayResult = $this -> findAggregatedStatsByWeek($player, $queueId, $searchStartAt, $searchEndAt, $groupByField);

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
     * @param DateTime $searchStartAt Only stats after this date will be returned
     * @param DateTime $searchEndAt Only stats before this date will be returned
     * @return Collection<int, AggregatedGameStatistic> Return a collection of AggregatedGameStatistic per week number.
     * The week number will be use as key inside collection (ie. 202104).
     */
    public function findGlobalStatsPerWeek(Player $player,
                                           string $queueId,
                                           DateTime $searchStartAt,
                                           DateTime $searchEndAt): Collection
    {
        $arrayResult = $this->findAggregatedStatsByWeek($player, $queueId, $searchStartAt, $searchEndAt, null, true);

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

}
