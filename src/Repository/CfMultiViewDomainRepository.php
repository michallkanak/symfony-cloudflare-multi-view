<?php

namespace Michallkanak\SymfonyCloudflareMultiView\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Michallkanak\SymfonyCloudflareMultiView\Entity\CfMultiViewDomain;

/**
 * @extends ServiceEntityRepository<CfMultiViewDomain>
 */
class CfMultiViewDomainRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CfMultiViewDomain::class);
    }

    /**
     * @return CfMultiViewDomain[]
     */
    public function findActiveDomains(): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.isActive = :val')
            ->setParameter('val', true)
            ->getQuery()
            ->getResult()
        ;
    }
}
