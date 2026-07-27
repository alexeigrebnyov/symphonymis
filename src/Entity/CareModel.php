<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CareModelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CareModelRepository::class)]
#[ORM\Table(name: 'MODELS')]
#[ORM\UniqueConstraint(name: 'UNIQ_MODEL_CODE', columns: ['CODE'])]
#[UniqueEntity(fields: ['code'], message: 'Модель с таким кодом уже существует.')]
class CareModel
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'Models_ID')]
    private ?int $id = null;

    #[ORM\Column(name: 'CODE', length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[A-Z0-9_-]+$/', message: 'Используйте латинские заглавные буквы, цифры, _ или -.')]
    private string $code = '';

    #[ORM\Column(name: 'ModeleName', length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $name = '';

    #[ORM\Column(name: 'FPTitle', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $formTitle = null;

    #[ORM\Column(name: 'NEED_APPROVING', options: ['default' => false])]
    private bool $approvalRequired = false;

    #[ORM\Column(name: 'CAN_CREATE_MOTCONSU', options: ['default' => true])]
    private bool $consultationEnabled = true;

    /** @var Collection<int, ModelTemplate> */
    #[ORM\OneToMany(mappedBy: 'careModel', targetEntity: ModelTemplate::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $templates;

    /** @var Collection<int, Consultation> */
    #[ORM\OneToMany(mappedBy: 'careModel', targetEntity: Consultation::class)]
    private Collection $consultations;

    public function __construct()
    {
        $this->templates = new ArrayCollection();
        $this->consultations = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getCode(): string { return $this->code; }
    public function setCode(string $value): self { $this->code = mb_strtoupper(trim($value)); return $this; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): self { $this->name = trim($value); return $this; }
    public function getFormTitle(): ?string { return $this->formTitle; }
    public function setFormTitle(?string $value): self { $this->formTitle = $value ? trim($value) : null; return $this; }
    public function isApprovalRequired(): bool { return $this->approvalRequired; }
    public function setApprovalRequired(bool $value): self { $this->approvalRequired = $value; return $this; }
    public function isConsultationEnabled(): bool { return $this->consultationEnabled; }
    public function setConsultationEnabled(bool $value): self { $this->consultationEnabled = $value; return $this; }
    /** @return Collection<int, ModelTemplate> */
    public function getTemplates(): Collection { return $this->templates; }
    /** @return Collection<int, Consultation> */
    public function getConsultations(): Collection { return $this->consultations; }
    public function __toString(): string { return sprintf('%s (%s)', $this->name, $this->code); }
}
