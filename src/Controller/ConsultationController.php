<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Consultation;
use App\Entity\Patient;
use App\Form\ConsultationType;
use App\Repository\ConsultationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/consultations', name: 'app_consultation_')]
final class ConsultationController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(ConsultationRepository $repository): Response
    {
        return $this->render('consultation/index.html.twig', [
            'consultations' => $repository->findBy([], ['consultationDate' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->handleForm(new Consultation(), $request, $entityManager);
    }

    #[Route('/new/for-patient/{patient}', name: 'new_for_patient', requirements: ['patient' => '\d+'], methods: ['GET', 'POST'])]
    public function newForPatient(
        #[MapEntity(id: 'patient')] Patient $patient,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        return $this->handleForm((new Consultation())->setPatient($patient), $request, $entityManager);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Consultation $consultation): Response
    {
        return $this->render('consultation/show.html.twig', ['consultation' => $consultation]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Consultation $consultation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // PATIENTS_ID в заключении денормализован: при смене пациента синхронизируем его.
            $consultation->getConclusion()?->setConsultation($consultation);
            $entityManager->flush();
            $this->addFlash('success', 'Приём обновлён.');

            return $this->redirectToRoute('app_consultation_show', ['id' => $consultation->getId()]);
        }

        return $this->render('consultation/form.html.twig', [
            'form' => $form,
            'title' => 'Редактирование приёма',
            'consultation' => $consultation,
        ]);
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Consultation $consultation, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-consultation-'.$consultation->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        $patientId = $consultation->getPatient()?->getId();
        $entityManager->remove($consultation);
        $entityManager->flush();
        $this->addFlash('success', 'Приём удалён.');

        return $patientId
            ? $this->redirectToRoute('app_patient_show', ['id' => $patientId])
            : $this->redirectToRoute('app_consultation_index');
    }

    private function handleForm(
        Consultation $consultation,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($consultation);
            $entityManager->flush();
            $this->addFlash('success', 'Приём создан.');

            return $this->redirectToRoute('app_consultation_show', ['id' => $consultation->getId()]);
        }

        return $this->render('consultation/form.html.twig', [
            'form' => $form,
            'title' => 'Новый приём',
            'consultation' => $consultation,
        ]);
    }
}
