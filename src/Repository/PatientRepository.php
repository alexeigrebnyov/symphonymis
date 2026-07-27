<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Patient> */
final class PatientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Patient::class);
    }

    /** @return list<Patient> */
    public function search(?string $query, bool $includeArchived = false): array
    {
        $qb = $this->createQueryBuilder('patient')
            ->orderBy('patient.lastName', 'ASC')
            ->addOrderBy('patient.firstName', 'ASC');

        if (!$includeArchived) {
            $qb->andWhere('patient.archived = false');
        }

        if ($query !== null && trim($query) !== '') {
            $query = mb_strtolower(trim($query));
            $qb->andWhere(
                $qb->expr()->orX(
                    'LOWER(patient.lastName) LIKE :query',
                    'LOWER(patient.firstName) LIKE :query',
                    'LOWER(patient.medicalRecordNumber) LIKE :query',
                ),
            )->setParameter('query', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
