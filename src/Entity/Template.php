<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\TemplateRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TemplateRepository::class)]
#[ORM\Table(name: 'TEMPLATES')]
class Template
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'TEMPLATE_ID')]
    private ?int $id = null;


    /**
     * TEMPLATE_ID оставлен скаляром: DDL таблицы TEMPLATE в исходниках отсутствует.
     * Когда справочник появится, поле можно заменить связью ManyToOne.
     */
   #[ORM\ManyToOne(inversedBy: 'modelTemplates')]
   #[ORM\JoinColumn(name: 'Model_template_ID', referencedColumnName: 'MODEL_TEMPLATES_ID', nullable: true, onDelete: 'CASCADE')]
   private ?ModelTemplate $modelTemplate = null;
   /*private ?int $modelTemplateId = null;*/

    #[ORM\Column(name: 'Type', nullable: true)]
    private ?int $type = null;

     #[ORM\Column(name: 'FileName', length: 50, nullable: true)]
     private ?string $fileName = null;

     #[ORM\Column(name: 'Descriptor', length: 255, nullable: true)]
     private ?string $descriptor = null;


    public function getId(): ?int { return $this->id; }
    public function getModelTemplate(): ?ModelTemplate { return $this->modelTemplate; }
    /*public function getModelTemplateId(): ?int { return $this->modelTemplateId; }*/
    public function setModelTemplate(?ModelTemplate $value): self { $this->modelTemplate = $value; return $this; }
    /*public function setModelTemplateId(?int $value): self { $this->modelTemplateId = $value; return $this; }*/
    public function getType(): ?int { return $this->type; }
    public function setType(?int $value): self { $this->type = $value; return $this; }
    public function getFileName(): ?string { return $this->fileName; }
    public function setFileName(?string $value): self { $this->fileName =$value ? trim($value) : null; return $this; }
    public function getDescriptor(): ?string { return $this->descriptor; }
    public function setDescriptor(?string $value): self { $this->descriptor =$value ? trim($value) : null; return $this; }


    public function __toString(): string
    {
        return sprintf('Тип: %s, файл: %s, описание: %s', $this->getType(), $this->getFileName(), $this->getDescriptor());
    }
}
