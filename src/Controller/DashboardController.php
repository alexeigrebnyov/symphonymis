<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CareModelRepository;
use App\Repository\ConsultationRepository;
use App\Repository\PatientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function index(
        PatientRepository $patients,
        ConsultationRepository $consultations,
        CareModelRepository $careModels,
    ): Response {
        return $this->render('dashboard/index.html.twig', [
            'patient_count' => $patients->count([]),
            'consultation_count' => $consultations->count([]),
            'model_count' => $careModels->count([]),
            'recent_consultations' => $consultations->findRecent(),
        ]);
    }
}
