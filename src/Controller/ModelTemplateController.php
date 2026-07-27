<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\CareModel;
use App\Entity\ModelTemplate;
use App\Form\ModelTemplateType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/settings/templates', name: 'app_model_template_')]
final class ModelTemplateController extends AbstractController
{
    #[Route('/new/for-model/{model}', name: 'new', requirements: ['model' => '\d+'], methods: ['GET', 'POST'])]
    public function new(
        #[MapEntity(id: 'model')] CareModel $careModel,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        return $this->handleForm(
            (new ModelTemplate())->setCareModel($careModel),
            $request,
            $entityManager,
            'Новый шаблон',
        );
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(ModelTemplate $template, Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->handleForm($template, $request, $entityManager, 'Редактирование шаблона');
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(ModelTemplate $template, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-template-'.$template->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        $entityManager->remove($template);
        $entityManager->flush();
        $this->addFlash('success', 'Шаблон удалён.');

        return $this->redirectToRoute('app_care_model_index');
    }

    private function handleForm(
        ModelTemplate $template,
        Request $request,
        EntityManagerInterface $entityManager,
        string $title,
    ): Response {
        $form = $this->createForm(ModelTemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($template);
            $entityManager->flush();
            $this->addFlash('success', 'Шаблон сохранён.');

            return $this->redirectToRoute('app_care_model_index');
        }

        return $this->render('model_template/form.html.twig', [
            'form' => $form,
            'title' => $title,
            'template' => $template,
        ]);
    }
}
