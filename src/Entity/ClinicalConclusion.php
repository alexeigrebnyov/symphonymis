<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ClinicalConclusionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ClinicalConclusionRepository::class)]
#[ORM\Table(name: 'DATA_W671_VRT_ZAKL')]
#[ORM\HasLifecycleCallbacks]
class ClinicalConclusion
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'DATA_W671_VRT_ZAKL_ID')]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'conclusion')]
    #[ORM\JoinColumn(name: 'MOTCONSU_ID', referencedColumnName: 'MOTCONSU_ID', nullable: false, unique: true, onDelete: 'CASCADE')]
    private ?Consultation $consultation = null;

    /**
     * PATIENTS_ID дублирует путь conclusion -> consultation -> patient из исходного DDL.
     * Сеттер консультации синхронизирует его, а Callback ниже защищает инвариант.
     */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'PATIENTS_ID', referencedColumnName: 'PATIENTS_ID', nullable: false, onDelete: 'RESTRICT')]
    private ?Patient $patient = null;

    #[ORM\Column(name: 'DATE_CONSULTATION', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $consultationDate;

    #[ORM\Column(name: 'DIAGNOZ_OSNOVNOY', nullable: true)]
    #[Assert\Positive(message: 'ID диагноза должен быть положительным.')]
    private ?int $primaryDiagnosisId = null;

    #[ORM\Column(name: 'DIAGNOZ_SOPUTSTVUYUSCHIY', type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $additionalDiagnoses = null;

    #[ORM\Column(name: 'PLAN_DOOBSLEDOVANIYA_PRED', type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $examinationPlan = null;

    #[ORM\Column(name: 'POVTORNAYA_KONSUL_TACIYA_', type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000)]
    private ?string $followUp = null;

    #[ORM\Column(name: 'REKOMENDOVAN_METOD_LECHEN', nullable: true)]
    #[Assert\Positive(message: 'ID метода лечения должен быть положительным.')]
    private ?int $recommendedTreatmentMethodId = null;

    #[ORM\Column(name: 'KRN_CREATE_DATE', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'KRN_MODIFY_DATE', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->consultationDate = $now;
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    #[ORM\PreUpdate]
    public function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[Assert\Callback]
    public function validatePatientConsistency(ExecutionContextInterface $context): void
    {
        if ($this->consultation !== null && $this->patient !== $this->consultation->getPatient()) {
            $context->buildViolation('Пациент заключения должен совпадать с пациентом приёма.')
                ->atPath('consultation')
                ->addViolation();
        }
    }

    public function getId(): ?int { return $this->id; }
    public function getConsultation(): ?Consultation { return $this->consultation; }

    public function setConsultation(Consultation $value): self
    {
        $this->consultation = $value;
        $this->patient = $value->getPatient();
        $this->consultationDate = $value->getConsultationDate();
        if ($value->getConclusion() !== $this) {
            $value->setConclusion($this);
        }

        return $this;
    }

    public function getPatient(): ?Patient { return $this->patient; }
    public function getConsultationDate(): \DateTimeImmutable { return $this->consultationDate; }
    public function getPrimaryDiagnosisId(): ?int { return $this->primaryDiagnosisId; }
    public function setPrimaryDiagnosisId(?int $value): self { $this->primaryDiagnosisId = $value; return $this; }
    public function getAdditionalDiagnoses(): ?string { return $this->additionalDiagnoses; }
    public function setAdditionalDiagnoses(?string $value): self { $this->additionalDiagnoses = $value ? trim($value) : null; return $this; }
    public function getExaminationPlan(): ?string { return $this->examinationPlan; }
    public function setExaminationPlan(?string $value): self { $this->examinationPlan = $value ? trim($value) : null; return $this; }
    public function getFollowUp(): ?string { return $this->followUp; }
    public function setFollowUp(?string $value): self { $this->followUp = $value ? trim($value) : null; return $this; }
    public function getRecommendedTreatmentMethodId(): ?int { return $this->recommendedTreatmentMethodId; }
    public function setRecommendedTreatmentMethodId(?int $value): self { $this->recommendedTreatmentMethodId = $value; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
}
