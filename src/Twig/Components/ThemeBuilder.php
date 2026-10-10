<?php

namespace E9li\UxToolkit\Twig\Components;

use E9li\UxToolkit\Theme\Theme;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('e9li:ThemeBuilder', template: '@e9li/components/ThemeBuilder.html.twig')]
final class ThemeBuilder
{
    use DefaultActionTrait;

    public function __construct(private readonly Theme $theme)
    {
    }

    #[LiveProp(writable: true)]
    public string $spec = '';

    #[LiveProp(writable: true)]
    public bool $dark = false;

    #[LiveProp]
    public string $previewUrl = '/preview';

    #[LiveProp]
    public ?string $homeUrl = null;

    public function mount(): void
    {
        if ('' === $this->spec) {
            $this->spec = json_encode($this->defaults(), JSON_THROW_ON_ERROR);
        }
    }

    public function css(): string
    {
        try {
            /** @var array<string, mixed> $data */
            $data = json_decode($this->spec, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $data = $this->defaults();
        }

        try {
            return $this->theme->toCss($data);
        } catch (\InvalidArgumentException) {
            return '/* Theme could not be generated. Check palette names and variable values. */';
        }
    }

    /** @return array<string, mixed> */
    public function state(): array
    {
        try {
            /** @var array<string, mixed> $data */
            $data = json_decode($this->spec, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $this->defaults();
        }

        return $data;
    }

    /** @return list<string> */
    public function palettes(): array
    {
        return Theme::TAILWIND_PALETTES;
    }

    /**
     * Optional Layer-2 overrides. An empty field keeps the stock token.
     *
     * @return list<array{name: string, tokens: list<array{var: string, hint: string}>}>
     */
    public function tokenGroups(): array
    {
        $group = static fn (string $name, array $tokens): array => [
            'name' => $name,
            'tokens' => array_map(
                static fn (array $token): array => ['var' => $token[0], 'hint' => $token[1]],
                $tokens,
            ),
        ];

        return [
            $group('Surfaces', [
                ['--ui-bg-page', 'neutral-50'],
                ['--ui-bg-surface', 'white'],
                ['--ui-bg-elevated', 'white'],
                ['--ui-bg-subtle', 'neutral-100'],
                ['--ui-bg-muted', 'neutral-200'],
            ]),
            $group('Text', [
                ['--ui-text-default', 'neutral-900'],
                ['--ui-text-heading', 'neutral-900'],
                ['--ui-text-muted', 'neutral-600'],
                ['--ui-text-subtle', 'neutral-400'],
                ['--ui-text-on-solid', 'white'],
            ]),
            $group('Borders', [
                ['--ui-border-default', 'neutral-300'],
                ['--ui-border-strong', 'neutral-400'],
                ['--ui-border-muted', 'neutral-200'],
            ]),
            $group('Overlays', [
                ['--ui-overlay-bg', 'neutral-900 / 50%'],
                ['--ui-dropdown-bg', 'white'],
                ['--ui-tooltip-bg', 'neutral-900'],
                ['--ui-tooltip-text', 'white'],
            ]),
        ];
    }

    /** @return array<string, mixed> */
    private function defaults(): array
    {
        $palette = static fn (string $name, string $hex): array => [
            'mode' => 'tailwind',
            'value' => $name,
            'hex' => $hex,
        ];

        return [
            'palettes' => [
                'primary' => $palette('blue', '#3b82f6'),
                'success' => $palette('green', '#22c55e'),
                'warning' => $palette('amber', '#f59e0b'),
                'danger' => $palette('red', '#ef4444'),
                'info' => $palette('sky', '#0ea5e9'),
                'neutral' => $palette('neutral', '#737373'),
            ],
            'radius' => '0.25rem',
            'font_size_base' => '100%',
            'font_family' => '',
            'variables' => [],
            'dark' => null,
        ];
    }
}
