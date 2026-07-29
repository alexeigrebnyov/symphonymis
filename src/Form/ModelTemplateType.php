<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ModelTemplate;
use App\Entity\Template;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

final class ModelTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('id', IntegerType::class, ['label' => 'ID', 'required' => false, 'attr' => ['cols' => 2], 'disabled'=>true])
            ->add('modelTemplates', EntityType::class, [
                'class' => Template::class,
                'multiple' => true,
                'by_reference' => false,
                'disabled'=>true,
                'label' => 'Макеты связанные с шаблоном',
                'help' => 'Макеты в общем списке, связанные с шаблоном выделены серым',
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
