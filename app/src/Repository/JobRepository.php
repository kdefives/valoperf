<?php


namespace App\Repository;

use Doctrine\ORM\EntityRepository;

class JobRepository extends EntityRepository
{
    /**
     * @param array|null $orderBy Field used to orderBy
     * @return Job[]
     */
    public function findAllOrderedBy(array $orderBy = null)
    {
        return $this->findBy(array(), $orderBy);
    }
}