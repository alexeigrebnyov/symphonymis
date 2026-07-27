<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ModelTemplate;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ModelTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sourceTemplateId', IntegerType::class, [
                'label' => 'ID шаблона во внешнем справочнике',
                'help' => 'Пока таблица TEMPLATE не передана, это намеренно обычное число.',
            ])
            ->add('language', null, ['label' => 'Язык', 'help' => 'Код локали: ru, en и т. п.'])
            ->add('formula', TextareaType::class, [
                'label' => 'Формула / содержимое',
                'required' => false,
                'attr' => ['rows' => 8],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ModelTemplate::class]);
    }
}
