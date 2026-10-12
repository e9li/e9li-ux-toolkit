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
            'tokenGroups' => self::tokenGroups(),
        ]);
    }

    /**
     * Every CSS custom property shipped in assets/styles/e9li-ux.css, grouped
     * for the design tokens section. Kind drives the swatch: color (default),
     * radius, spacing, style (renders "Aa" with prop: var(--token)),
     * or plain (value only).
     *
     * @return list<array{label: string, tokens: list<array{name: string, kind: string, prop?: string}>}>
     */
    private static function tokenGroups(): array
    {
        $colors = static fn (array $names): array => array_map(
            static fn (string $name): array => ['name' => '--ui-'.$name, 'kind' => 'color'],
            $names,
        );

        return [
            ['label' => 'Text', 'tokens' => $colors([
                'text-heading', 'text-default', 'text-muted', 'text-subtle',
                'text-on-solid', 'text-on-primary-solid', 'text-on-success-solid',
                'text-on-warning-solid', 'text-on-danger-solid', 'text-on-info-solid',
                'text-on-neutral-solid',
            ])],
            ['label' => 'Surfaces', 'tokens' => $colors([
                'bg-page', 'bg-surface', 'bg-elevated', 'bg-subtle', 'bg-muted',
                'bg-hover', 'bg-active', 'bg-selected', 'table-bg-hover',
            ])],
            ['label' => 'Borders', 'tokens' => $colors([
                'border-default', 'border-strong', 'border-muted',
            ])],
            ['label' => 'Overlays & popovers', 'tokens' => $colors([
                'overlay-bg', 'dropdown-bg', 'dropdown-border', 'tooltip-bg', 'tooltip-text',
            ])],
            ['label' => 'Form fields', 'tokens' => $colors([
                'input-bg', 'input-bg-filled', 'input-bg-disabled', 'input-border',
                'input-text', 'input-text-disabled', 'input-placeholder', 'input-label',
                'input-description', 'input-icon', 'input-icon-hover',
                'error-text', 'error-border', 'error-ring',
            ])],
            ['label' => 'Navigation', 'tokens' => $colors([
                'nav-item-text', 'nav-item-text-active', 'nav-item-bg-hover',
                'nav-item-bg-active', 'nav-group-bg-active',
            ])],
            ['label' => 'Tabs', 'tokens' => $colors([
                'tab-text-inactive', 'tab-text-hover', 'tab-text-active',
                'tab-border-active', 'tab-border-inactive',
            ])],
            ['label' => 'Switch', 'tokens' => $colors([
                'switch-track-off', 'switch-thumb',
            ])],
            ['label' => 'Segmented', 'tokens' => $colors([
                'segmented-bg', 'segmented-item-bg', 'segmented-text', 'segmented-text-active',
            ])],
            ['label' => 'Typography', 'tokens' => [
                ['name' => '--ui-font-sans', 'kind' => 'style', 'prop' => 'font-family'],
                ['name' => '--ui-font-mono', 'kind' => 'style', 'prop' => 'font-family'],
                ['name' => '--ui-font-family', 'kind' => 'style', 'prop' => 'font-family'],
                ['name' => '--ui-font-size-base', 'kind' => 'style', 'prop' => 'font-size'],
                ['name' => '--ui-font-light', 'kind' => 'style', 'prop' => 'font-weight'],
                ['name' => '--ui-font-normal', 'kind' => 'style', 'prop' => 'font-weight'],
                ['name' => '--ui-font-medium', 'kind' => 'style', 'prop' => 'font-weight'],
                ['name' => '--ui-font-semibold', 'kind' => 'style', 'prop' => 'font-weight'],
                ['name' => '--ui-font-bold', 'kind' => 'style', 'prop' => 'font-weight'],
            ]],
            ['label' => 'Radius & spacing', 'tokens' => [
                ['name' => '--ui-radius-default', 'kind' => 'radius'],
                ['name' => '--ui-spacing', 'kind' => 'spacing'],
            ]],
            ['label' => 'Motion', 'tokens' => [
                ['name' => '--ui-transition-fast', 'kind' => 'plain'],
            ]],
            ['label' => 'Elevation', 'tokens' => [
                ['name' => '--ui-z-dropdown', 'kind' => 'plain'],
                ['name' => '--ui-z-modal', 'kind' => 'plain'],
                ['name' => '--ui-z-tooltip', 'kind' => 'plain'],
            ]],
        ];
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
        if ($form->isSubmitted() && $form->isValid()) {
            $saved = $form->getData();
            $file = $form->get('attachment')->getData();
            if ($file) {
                $saved['attachment'] = $file->getClientOriginalName();
            }
            $request->getSession()->getFlashBag()->add('saved', $saved);

            return $this->redirectToRoute('forms');
        }

        return $this->render('showcase/forms.html.twig', [
            'form' => $form,
        ]);
    }
}
