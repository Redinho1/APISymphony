<?php

namespace App\Repository;

use App\Entity\Concurrent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Concurrent>
 */
class ConcurrentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Concurrent::class);
    }

    /**
     * @return Concurrent[] Returns an array of Concurrent objects
     */
    public function findByCategorie($categorie) : array
    {
        return $this->createQueryBuilder('c')
            ->where('c.categorieC = :val')
            ->setParameter('val', $categorie)
            ->getQuery()
            ->getResult();
    }

    public function findByGenre($genre) : array
    {
        return $this->createQueryBuilder('g')
            ->where('g.genreC = :val')
            ->setParameter('val', $genre)
            ->getQuery()
            ->getResult();
    }
    
    
    //    /**
    //    * @return Concurrent[] Returns an array of Concurrent objects
    //    */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Concurrent
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
