<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\CareModel;
use App\Entity\ClinicalConclusion;
use App\Entity\Consultation;
use App\Entity\Patient;
use App\Enum\ConsultationStatus;
use App\Enum\PatientSex;
use PHPUnit\Framework\TestCase;

final class ClinicalModelTest extends TestCase
{
    public function testPatientNameAndNormalizedValues(): void
    {
        $patient = (new Patient())
            ->setLastName('  Иванова ')
            ->setFirstName(' Анна ')
            ->setMiddleName(' Сергеевна ')
            ->setEmail(' DEMO@EXAMPLE.TEST ')
            ->setSex(PatientSex::Female);

        self::assertSame('Иванова Анна Сергеевна', $patient->getFullName());
        self::assertSame('demo@example.test', $patient->getEmail());
        self::assertSame(PatientSex::Female, $patient->getSex());
    }

    public function testConclusionCopiesDenormalizedPatientAndDateFromConsultation(): void
    {
        $patient = (new Patient())->setLastName('Иванова')->setFirstName('Анна');
        $date = new \DateTimeImmutable('2026-07-27 10:30:00');
        $consultation = (new Consultation())
            ->setPatient($patient)
            ->setCareModel((new CareModel())->setCode('TEST')->setName('Тест'))
            ->setConsultationDate($date)
            ->setReason('Тестовый приём');

        $conclusion = (new ClinicalConclusion())->setConsultation($consultation);

        self::assertSame($patient, $conclusion->getPatient());
        self::assertSame($date, $conclusion->getConsultationDate());
        self::assertSame($conclusion, $consultation->getConclusion());
    }

    public function testApprovalStatusSetsAndClearsApprovalDate(): void
    {
        $consultation = new Consultation();

        $consultation->setStatus(ConsultationStatus::Approved);
        self::assertNotNull($consultation->getApprovedAt());

        $consultation->setStatus(ConsultationStatus::Draft);
        self::assertNull($consultation->getApprovedAt());
    }
}
