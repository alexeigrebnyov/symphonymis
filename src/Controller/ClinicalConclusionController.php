<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\ClinicalConclusion;
use App\Entity\Consultation;
use App\Form\ClinicalConclusionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/conclusions', name: 'app_conclusion_')]
final class ClinicalConclusionController extends AbstractController
{
    #[Route('/new/for-consultation/{consultation}', name: 'new', requirements: ['consultation' => '\d+'], methods: ['GET', 'POST'])]
    public function new(
        #[MapEntity(id: 'consultation')] Consultation $consultation,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if ($consultation->getConclusion() !== null) {
            return $this->redirectToRoute('app_conclusion_edit', ['id' => $consultation->getConclusion()->getId()]);
        }

        $conclusion = (new ClinicalConclusion())->setConsultation($consultation);
        $form = $this->createForm(ClinicalConclusionType::class, $conclusion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($conclusion);
            $entityManager->flush();
            $this->addFlash('success', 'Заключение сохранено.');

            return $this->redirectToRoute('app_consultation_show', ['id' => $consultation->getId()]);
        }

        return $this->render('conclusion/form.html.twig', [
            'form' => $form,
            'title' => 'Новое заключение',
            'conclusion' => $conclusion,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(ClinicalConclusion $conclusion, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClinicalConclusionType::class, $conclusion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Заключение обновлено.');

            return $this->redirectToRoute('app_consultation_show', [
                'id' => $conclusion->getConsultation()?->getId(),
            ]);
        }

        return $this->render('conclusion/form.html.twig', [
            'form' => $form,
            'title' => 'Редактирование заключения',
            'conclusion' => $conclusion,
        ]);
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(ClinicalConclusion $conclusion, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-conclusion-'.$conclusion->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        $consultationId = $conclusion->getConsultation()?->getId();
        $entityManager->remove($conclusion);
        $entityManager->flush();
        $this->addFlash('success', 'Заключение удалено.');

        return $this->redirectToRoute('app_consultation_show', ['id' => $consultationId]);
    }
}
