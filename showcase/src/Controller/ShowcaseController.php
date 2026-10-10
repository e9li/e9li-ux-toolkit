<?php

namespace App\Controller;

use App\Form\DemoType;
use App\ShowcaseSnippets;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShowcaseController extends AbstractController
{
    #[Route('/', name: 'showcase')]
    public function index(Request $request): Response
    {
        $page = max(1, min(5, $request->query->getInt('page', 1)));

        return $this->render('showcase/index.html.twig', [
            'page' => $page,
            'snippets' => ShowcaseSnippets::all(),
            'columns' => [
                [
                    'id' => 'planned',
                    'title' => 'Planned',
                    'cards' => [
                        ['id' => 'privacy', 'title' => 'Update privacy policy', 'body' => 'Review the draft'],
                    ],
                ],
                [
                    'id' => 'doing',
                    'title' => 'In progress',
                    'cards' => [
                        ['id' => 'tokens', 'title' => 'Token pass', 'body' => 'Check dark mode'],
                    ],
                ],
                [
                    'id' => 'done',
                    'title' => 'Done',
                    'cards' => [
                        ['id' => 'launch', 'title' => 'Launch checklist', 'body' => 'Ship the toolkit'],
                    ],
                ],
            ],
            'countries' => [
                ['value' => 'ch', 'label' => 'Switzerland'],
                ['value' => 'de', 'label' => 'Germany'],
                ['value' => 'fr', 'label' => 'France'],
                ['value' => 'it', 'label' => 'Italy'],
                ['value' => 'at', 'label' => 'Austria'],
            ],
        ]);
    }

    #[Route('/theme-builder', name: 'theme_builder')]
    public function themeBuilder(): Response
    {
        return $this->render('showcase/theme_builder.html.twig');
    }

    #[Route('/preview', name: 'preview')]
    public function preview(): Response
    {
        return $this->render('showcase/preview.html.twig', [
            'members' => [
                ['name' => 'Sergei Sobolev', 'email' => 'sergei@acme.ru', 'role' => 'Admin', 'status' => 'Active'],
                ['name' => 'Yevgenia Zhabotinskaya', 'email' => 'yevgenia@acme.ru', 'role' => 'Editor', 'status' => 'Active'],
                ['name' => 'Nikolai Petrovich', 'email' => 'petrovich@acme.ru', 'role' => 'Viewer', 'status' => 'Invited'],
                ['name' => 'Andrei Yershov', 'email' => 'andrei@acme.ru', 'role' => 'Editor', 'status' => 'Disabled'],
            ],
        ]);
    }

    #[Route('/forms', name: 'forms')]
    public function forms(Request $request): Response
    {
        $form = $this->createForm(DemoType::class);
        $form->handleRequest($request);
        $saved = null;
        if ($form->isSubmitted() && $form->isValid()) {
            $saved = $form->getData();
            $file = $form->get('attachment')->getData();
            if ($file) {
                $saved['attachment'] = $file->getClientOriginalName();
            }
        }

        return $this->render('showcase/forms.html.twig', [
            'form' => $form,
            'saved' => $saved,
        ]);
    }
}
