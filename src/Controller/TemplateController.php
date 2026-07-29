<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\ModelTemplate;
use App\Entity\Template;
use App\Form\TemplateType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\TemplateRepository;

#[Route('/settings/sourcetemplates', name: 'app_template_')]
final class TemplateController extends AbstractController
{

 #[Route('', name: 'index', methods: ['GET'])]
    public function index(TemplateRepository $repository): Response
    {
        return $this->render('template/index.html.twig', [
            'templates' => $repository->findBy([], ['id' => 'ASC']),
        ]);
    }

     #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
        public function newTemplate(
            Request $request,
            EntityManagerInterface $entityManager,
        ): Response {
            return $this->handleForm(
                (new Template()),
                $request,
                $entityManager,
                'Новый макет',
            );
        }

    #[Route('/new/for-model/{model}', name: 'new_for_model', requirements: ['model' => '\d+'], methods: ['GET', 'POST'])]
    public function newForModelTemplate(
        #[MapEntity(id: 'model')] ModelTemplate $modelTemplate,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        return $this->handleForm(
            (new Template())->setModelTemplate($modelTemplate),
            $request,
            $entityManager,
            'Новый макет',
        );
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Template $template, Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->handleForm($template, $request, $entityManager, 'Редактирование макета');
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Template $template, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete-template-'.$template->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Некорректный CSRF-токен.');
        }

        $entityManager->remove($template);
        $entityManager->flush();
        $this->addFlash('success', 'макет удалён.');

        return $this->redirectToRoute('app_template_index');
    }

    private function handleForm(
        Template $template,
        Request $request,
        EntityManagerInterface $entityManager,
        string $title,
    ): Response {
        $form = $this->createForm(TemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($template);
            $entityManager->flush();
            $this->addFlash('success', 'макет сохранён.');

            return $this->redirectToRoute('app_template_index');
        }

        return $this->render('template/form.html.twig', [
            'form' => $form,
            'title' => $title,
            'template' => $template,
        ]);
    }
}
