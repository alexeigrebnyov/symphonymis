<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\CareModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CareModelType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', null, [
                'label' => 'Код',
                'help' => 'Стабильный машинный идентификатор, например PRIMARY_VISIT.',
            ])
            ->add('name', null, ['label' => 'Название'])
            ->add('formTitle', null, ['label' => 'Заголовок формы', 'required' => false])
            ->add('approvalRequired', CheckboxType::class, [
                'label' => 'Требуется утверждение',
                'required' => false,
            ])
            ->add('consultationEnabled', CheckboxType::class, [
                'label' => 'Можно создавать приёмы',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => CareModel::class]);
    }
}
