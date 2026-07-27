<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Patient;
use App\Form\PatientType;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/patients', name: 'app_patient_')]
final class PatientController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request, PatientRepository $repository): Response
    {
        $query = $request->query->getString('q');
        $includeArchived = $request->query->getBoolean('archived');

        return $this->render('patient/index.html.twig', [
            'patients' => $repository->search($query, $includeArchived),
            'query' => $query,
            'include_archived' => $includeArchived,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $patient = new Patient();
        $form = $this->createForm(PatientType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($patient);
            $entityManager->flush();
            $this->addFlash('success', 'Пациент добавлен.');

            return $this->redirectToRoute('app_patient_show', ['id' => $patient->getId()]);
        }

        return $this->render('patient/form.html.twig', [
            'form' => $form,
            'title' => 'Новый пациент',
            'patient' => $patient,
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Patient $patient): Response
    {
        return $this->render('patient/show.html.twig', ['patient' => $patient]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Patient $patient, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PatientType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Карточка пациента обновлена.');

            return $this->redirectToRoute('app_patient_show', ['id' => $patient->getId()]);
        }

        return $this->render('patient/form.html.twig', [
            'form' => $form,
            'title' => 'Редактирование пациента',
            'patient' => $patient,
        ]);
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Patient $patient, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-patient-'.$patient->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        if (!$patient->getConsultations()->isEmpty()) {
            $this->addFlash('error', 'Пациента с приёмами нельзя удалить. Переведите карту в архив.');
        } else {
            $entityManager->remove($patient);
            $entityManager->flush();
            $this->addFlash('success', 'Пациент удалён.');
        }

        return $this->redirectToRoute('app_patient_index');
    }
}
