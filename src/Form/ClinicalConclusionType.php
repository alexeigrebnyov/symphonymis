<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ClinicalConclusion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ClinicalConclusionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('primaryDiagnosisId', IntegerType::class, [
                'label' => 'ID основного диагноза',
                'required' => false,
                'help' => 'Справочник диагнозов отсутствует в переданном DDL, поэтому пока хранится внешний ID.',
            ])
            ->add('additionalDiagnoses', TextareaType::class, [
                'label' => 'Сопутствующие диагнозы',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
            ->add('examinationPlan', TextareaType::class, [
                'label' => 'План дообследования',
                'required' => false,
                'attr' => ['rows' => 5],
            ])
            ->add('followUp', TextareaType::class, [
                'label' => 'Повторная консультация',
                'required' => false,
                'attr' => ['rows' => 3],
            ])
            ->add('recommendedTreatmentMethodId', IntegerType::class, [
                'label' => 'ID рекомендованного метода лечения',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ClinicalConclusion::class]);
    }
}
