<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\CareModel;
use App\Entity\Consultation;
use App\Entity\Patient;
use App\Enum\ConsultationStatus;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ConsultationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'label' => 'Пациент',
                'choice_label' => static fn (Patient $patient): string => (string) $patient,
                'query_builder' => static fn (EntityRepository $repository) => $repository
                    ->createQueryBuilder('patient')
                    ->where('patient.archived = false')
                    ->orderBy('patient.lastName', 'ASC'),
            ])
            ->add('careModel', EntityType::class, [
                'class' => CareModel::class,
                'label' => 'Модель приёма',
                'choice_label' => static fn (CareModel $model): string => (string) $model,
                'query_builder' => static fn (EntityRepository $repository) => $repository
                    ->createQueryBuilder('model')
                    ->where('model.consultationEnabled = true')
                    ->orderBy('model.name', 'ASC'),
            ])
            ->add('consultationDate', DateTimeType::class, [
                'label' => 'Дата и время',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('status', EnumType::class, [
                'class' => ConsultationStatus::class,
                'label' => 'Статус',
                'choice_label' => static fn (ConsultationStatus $status): string => $status->label(),
            ])
            ->add('reason', TextareaType::class, [
                'label' => 'Причина обращения',
                'attr' => ['rows' => 4],
            ])
            ->add('history', TextareaType::class, [
                'label' => 'История заболевания',
                'required' => false,
                'attr' => ['rows' => 5],
            ])
            ->add('examination', TextareaType::class, [
                'label' => 'Общий осмотр',
                'required' => false,
                'attr' => ['rows' => 5],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Consultation::class]);
    }
}
