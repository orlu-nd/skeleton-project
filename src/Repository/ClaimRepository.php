<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\Repository;

use ApiPlatform\Doctrine\Orm\Paginator;
use App\Entity\Claim;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator as DoctrinePaginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Claim>
 */
class ClaimRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $managerRegistry)
    {
        parent::__construct($managerRegistry, Claim::class);
    }

    public function save(Claim $claim, bool $persist = true): void
    {
        if ($persist) {
            $this->getEntityManager()->persist($claim);
        }

        $this->getEntityManager()->flush();
    }

    public function remove(Claim $claim): void
    {
        $this->getEntityManager()->remove($claim);
        $this->getEntityManager()->flush();
    }

    public function findBySpecific(
        int $itemsPerPage = 10,
        int $page = 1,
        string $orderBy = 'createdAt',
        string $direction = 'DESC',
    ): Paginator {
        if ($itemsPerPage > 25) {
            $itemsPerPage = 25;
        }

        $firstResult = ($page - 1) * $itemsPerPage;

        $queryBuilder = $this->createQueryBuilder('claim')
            ->setFirstResult($firstResult)
            ->setMaxResults($itemsPerPage)
            ->orderBy('claim.'.$orderBy, $direction)
            ->groupBy('claim.id')
        ;

        $doctrinePaginator = new DoctrinePaginator($queryBuilder);

        return new Paginator($doctrinePaginator);
    }
}
