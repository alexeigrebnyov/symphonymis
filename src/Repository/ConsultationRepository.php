<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Consultation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Consultation> */
final class ConsultationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Consultation::class);
    }

    /** @return list<Consultation> */
    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('consultation')
            ->addSelect('patient', 'careModel')
            ->join('consultation.patient', 'patient')
            ->join('consultation.careModel', 'careModel')
            ->orderBy('consultation.consultationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
