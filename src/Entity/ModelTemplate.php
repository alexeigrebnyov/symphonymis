<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ModelTemplateRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ModelTemplateRepository::class)]
#[ORM\Table(name: 'MODEL_TEMPLATES')]
class ModelTemplate
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'MODEL_TEMPLATES_ID')]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'templates')]
    #[ORM\JoinColumn(name: 'MODELS_ID', referencedColumnName: 'Models_ID', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ?CareModel $careModel = null;

    /**
     * TEMPLATE_ID оставлен скаляром: DDL таблицы TEMPLATE в исходниках отсутствует.
     * Когда справочник появится, поле можно заменить связью ManyToOne.
     */
      /** @var Collection<int, ModelTemplate> */
     #[ORM\OneToMany(mappedBy: 'modelTemplate', targetEntity: Template::class, cascade: ['persist'], orphanRemoval: true)]
     private Collection $modelTemplates;

    #[ORM\Column(name: 'FORMULE', type: Types::TEXT, nullable: true)]
    private ?string $formula = null;

    #[ORM\Column(name: 'LANG', length: 10, options: ['default' => 'ru'])]
    #[Assert\Locale(canonicalize: true)]
    private string $language = 'ru';

    public function getId(): ?int { return $this->id; }
    public function getCareModel(): ?CareModel { return $this->careModel; }
    public function setCareModel(?CareModel $value): self { $this->careModel = $value; return $this; }
    public function getFormula(): ?string { return $this->formula; }
    public function setFormula(?string $value): self { $this->formula = $value ? trim($value) : null; return $this; }
    public function getLanguage(): string { return $this->language; }
    public function setLanguage(string $value): self { $this->language = mb_strtolower(trim($value)); return $this; }
    public function getModelTemplates(): Collection { return $this->modelTemplates; }
    public function setModelTemplates(?Collection $value): self { $this->modelTemplates = $value; return $this; }
}
