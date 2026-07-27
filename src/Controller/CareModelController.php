<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\CareModel;
use App\Form\CareModelType;
use App\Repository\CareModelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/settings/models', name: 'app_care_model_')]
final class CareModelController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(CareModelRepository $repository): Response
    {
        return $this->render('care_model/index.html.twig', [
            'models' => $repository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->handleForm(new CareModel(), $request, $entityManager, 'Новая модель приёма');
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(CareModel $careModel, Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->handleForm($careModel, $request, $entityManager, 'Редактирование модели');
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(CareModel $careModel, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-model-'.$careModel->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        if (!$careModel->getConsultations()->isEmpty()) {
            $this->addFlash('error', 'Модель используется в приёмах и не может быть удалена.');
        } else {
            $entityManager->remove($careModel);
            $entityManager->flush();
            $this->addFlash('success', 'Модель удалена.');
        }

        return $this->redirectToRoute('app_care_model_index');
    }

    private function handleForm(
        CareModel $careModel,
        Request $request,
        EntityManagerInterface $entityManager,
        string $title,
    ): Response {
        $form = $this->createForm(CareModelType::class, $careModel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($careModel);
            $entityManager->flush();
            $this->addFlash('success', 'Модель сохранена.');

            return $this->redirectToRoute('app_care_model_index');
        }

        return $this->render('care_model/form.html.twig', [
            'form' => $form,
            'title' => $title,
            'model' => $careModel,
        ]);
    }
}
