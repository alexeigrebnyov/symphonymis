<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Patient;
use App\Enum\PatientSex;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PatientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('medicalRecordNumber', null, ['label' => 'Номер медицинской карты'])
            ->add('lastName', null, ['label' => 'Фамилия'])
            ->add('firstName', null, ['label' => 'Имя'])
            ->add('middleName', null, ['label' => 'Отчество', 'required' => false])
            ->add('sex', EnumType::class, [
                'class' => PatientSex::class,
                'label' => 'Пол',
                'choice_label' => static fn (PatientSex $sex): string => $sex->label(),
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Дата рождения',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('phone', TelType::class, ['label' => 'Телефон', 'required' => false])
            ->add('email', EmailType::class, ['label' => 'E-mail', 'required' => false])
            ->add('archived', CheckboxType::class, [
                'label' => 'Архивная карта',
                'required' => false,
                'help' => 'Архивирование безопаснее физического удаления медицинской записи.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Patient::class]);
    }
}
