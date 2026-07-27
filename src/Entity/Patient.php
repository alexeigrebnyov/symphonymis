<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\PatientSex;
use App\Repository\PatientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PatientRepository::class)]
#[ORM\Table(name: 'PATIENTS')]
#[ORM\UniqueConstraint(name: 'UNIQ_PATIENT_MEDICAL_RECORD', columns: ['NOMER_MEDICISKOJ_KART'])]
#[UniqueEntity(fields: ['medicalRecordNumber'], message: 'Такой номер медицинской карты уже существует.')]
#[ORM\HasLifecycleCallbacks]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'PATIENTS_ID')]
    private ?int $id = null;

    #[ORM\Column(name: 'NOMER_MEDICISKOJ_KART', length: 50, unique: true)]
    #[Assert\NotBlank(message: 'Укажите номер медицинской карты.')]
    #[Assert\Length(max: 50)]
    private string $medicalRecordNumber = '';

    #[ORM\Column(name: 'NOM', length: 100)]
    #[Assert\NotBlank(message: 'Укажите фамилию.')]
    #[Assert\Length(max: 100)]
    private string $lastName = '';

    #[ORM\Column(name: 'PRENOM', length: 100)]
    #[Assert\NotBlank(message: 'Укажите имя.')]
    #[Assert\Length(max: 100)]
    private string $firstName = '';

    #[ORM\Column(name: 'PATRONYME', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $middleName = null;

    #[ORM\Column(name: 'POL', type: Types::SMALLINT, enumType: PatientSex::class)]
    private PatientSex $sex = PatientSex::Unknown;

    #[ORM\Column(name: 'NE_LE', type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'Укажите дату рождения.')]
    #[Assert\LessThanOrEqual('today', message: 'Дата рождения не может быть в будущем.')]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(name: 'SYS_PHONE', length: 30, nullable: true)]
    #[Assert\Length(max: 30)]
    private ?string $phone = null;

    #[ORM\Column(name: 'EMAIL', length: 180, nullable: true)]
    #[Assert\Email(message: 'Укажите корректный e-mail.')]
    #[Assert\Length(max: 180)]
    private ?string $email = null;

    #[ORM\Column(name: 'ARCHIVE', options: ['default' => false])]
    private bool $archived = false;

    #[ORM\Column(name: 'CREATE_DATE_TIME', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'MODIFY_DATE_TIME', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $updatedAt;

    /** @var Collection<int, Consultation> */
    #[ORM\OneToMany(mappedBy: 'patient', targetEntity: Consultation::class)]
    #[ORM\OrderBy(['consultationDate' => 'DESC'])]
    private Collection $consultations;

    public function __construct()
    {
        $this->consultations = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getMedicalRecordNumber(): string { return $this->medicalRecordNumber; }
    public function setMedicalRecordNumber(string $value): self { $this->medicalRecordNumber = trim($value); return $this; }
    public function getLastName(): string { return $this->lastName; }
    public function setLastName(string $value): self { $this->lastName = trim($value); return $this; }
    public function getFirstName(): string { return $this->firstName; }
    public function setFirstName(string $value): self { $this->firstName = trim($value); return $this; }
    public function getMiddleName(): ?string { return $this->middleName; }
    public function setMiddleName(?string $value): self { $this->middleName = $value ? trim($value) : null; return $this; }
    public function getSex(): PatientSex { return $this->sex; }
    public function setSex(PatientSex $value): self { $this->sex = $value; return $this; }
    public function getBirthDate(): ?\DateTimeImmutable { return $this->birthDate; }
    public function setBirthDate(?\DateTimeImmutable $value): self { $this->birthDate = $value; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $value): self { $this->phone = $value ? trim($value) : null; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $value): self { $this->email = $value ? mb_strtolower(trim($value)) : null; return $this; }
    public function isArchived(): bool { return $this->archived; }
    public function setArchived(bool $value): self { $this->archived = $value; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    /** @return Collection<int, Consultation> */
    public function getConsultations(): Collection { return $this->consultations; }

    public function getFullName(): string
    {
        return trim(implode(' ', array_filter([$this->lastName, $this->firstName, $this->middleName])));
    }

    public function __toString(): string
    {
        return sprintf('%s — карта %s', $this->getFullName(), $this->medicalRecordNumber);
    }
}
