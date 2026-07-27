<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\ConsultationStatus;
use App\Repository\ConsultationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ConsultationRepository::class)]
#[ORM\Table(name: 'MOTCONSU')]
#[ORM\Index(name: 'IDX_MOTCONSU_DATE', columns: ['DATE_CONSULTATION'])]
#[ORM\HasLifecycleCallbacks]
class Consultation
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'MOTCONSU_ID')]
    private ?int $id = null;

    // ManyToOne — владеющая сторона: именно здесь лежит PATIENTS_ID.
    #[ORM\ManyToOne(inversedBy: 'consultations')]
    #[ORM\JoinColumn(name: 'PATIENTS_ID', referencedColumnName: 'PATIENTS_ID', nullable: false, onDelete: 'RESTRICT')]
    #[Assert\NotNull(message: 'Выберите пациента.')]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(inversedBy: 'consultations')]
    #[ORM\JoinColumn(name: 'MODELS_ID', referencedColumnName: 'Models_ID', nullable: false, onDelete: 'RESTRICT')]
    #[Assert\NotNull(message: 'Выберите модель приёма.')]
    private ?CareModel $careModel = null;

    #[ORM\Column(name: 'DATE_CONSULTATION', type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private \DateTimeImmutable $consultationDate;

    #[ORM\Column(name: 'REC_STATUS', length: 20, enumType: ConsultationStatus::class)]
    private ConsultationStatus $status = ConsultationStatus::Draft;

    #[ORM\Column(name: 'MOTIF_DE_CONSULTATION', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Опишите причину обращения.')]
    #[Assert\Length(max: 5000)]
    private string $reason = '';

    #[ORM\Column(name: 'ISTORIQ_ZABOLEVANIQ', type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $history = null;

    #[ORM\Column(name: 'OBHIJ_OSMOTR', type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $examination = null;

    #[ORM\Column(name: 'APPROVED_DATE_TIME', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $approvedAt = null;

    #[ORM\Column(name: 'CREATE_DATE_TIME', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'MODIFY_DATE_TIME', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $updatedAt;

    #[ORM\OneToOne(mappedBy: 'consultation', targetEntity: ClinicalConclusion::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private ?ClinicalConclusion $conclusion = null;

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

    public function getId(): ?int { return $this->id; }
    public function getPatient(): ?Patient { return $this->patient; }
    public function setPatient(?Patient $value): self { $this->patient = $value; return $this; }
    public function getCareModel(): ?CareModel { return $this->careModel; }
    public function setCareModel(?CareModel $value): self { $this->careModel = $value; return $this; }
    public function getConsultationDate(): \DateTimeImmutable { return $this->consultationDate; }
    public function setConsultationDate(\DateTimeImmutable $value): self { $this->consultationDate = $value; return $this; }
    public function getStatus(): ConsultationStatus { return $this->status; }
    public function setStatus(ConsultationStatus $value): self
    {
        $this->status = $value;
        $this->approvedAt = $value === ConsultationStatus::Approved
            ? ($this->approvedAt ?? new \DateTimeImmutable())
            : null;

        return $this;
    }
    public function getReason(): string { return $this->reason; }
    public function setReason(string $value): self { $this->reason = trim($value); return $this; }
    public function getHistory(): ?string { return $this->history; }
    public function setHistory(?string $value): self { $this->history = $value ? trim($value) : null; return $this; }
    public function getExamination(): ?string { return $this->examination; }
    public function setExamination(?string $value): self { $this->examination = $value ? trim($value) : null; return $this; }
    public function getApprovedAt(): ?\DateTimeImmutable { return $this->approvedAt; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
    public function getConclusion(): ?ClinicalConclusion { return $this->conclusion; }

    public function setConclusion(?ClinicalConclusion $conclusion): self
    {
        $this->conclusion = $conclusion;
        if ($conclusion !== null && $conclusion->getConsultation() !== $this) {
            $conclusion->setConsultation($this);
        }

        return $this;
    }

    public function __toString(): string
    {
        return sprintf(
            '#%s · %s · %s',
            $this->id ?? 'new',
            $this->patient?->getFullName() ?? 'без пациента',
            $this->consultationDate->format('d.m.Y H:i'),
        );
    }
}
