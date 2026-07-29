<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ModelTemplate;
use App\Entity\Template;
use App\Form\ModelTemplateType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('modelTemplate', EntityType::class, [
                  'class' => ModelTemplate::class,
                      'choice_label' => static function (ModelTemplate $template): string {
                          return sprintf(
                              '#%d · %s · %s',
                              $template->getId(),
                              $template->getFormula(),
                              $template->getCareModel()?->getName() ?? 'Без модели',
                          );
                      },
              ])
            ->add('type', null, ['label' => 'Категория', 'help' => 'Категория'])
            ->add('fileName', null, ['label' => 'Файл', 'help' => 'Имя файла разметки'])
            ->add('descriptor', TextareaType::class, [
                'label' => 'описание услуг, использующих макет',
                'required' => false,
                'attr' => ['rows' => 8],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Template::class]);
    }
}
