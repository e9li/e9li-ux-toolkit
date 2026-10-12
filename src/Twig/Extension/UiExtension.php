<?php

namespace E9li\UxToolkit\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Class builders for the e9li control scale. Kept in PHP so every template
 * shares one map and copied Toolkit recipes can call the same functions.
 */
final class UiExtension extends AbstractExtension
{
    public function __construct(
        private readonly ?string $locale = null,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('e9li_button_class', $this->buttonClass(...)),
            new TwigFunction('e9li_badge_class', $this->badgeClass(...)),
            new TwigFunction('e9li_alert_class', $this->alertClass(...)),
            new TwigFunction('e9li_input_class', $this->inputClass(...)),
            new TwigFunction('e9li_icon_class', $this->iconClass(...)),
            new TwigFunction('e9li_tab_class', $this->tabClass(...)),
            new TwigFunction('e9li_locale', $this->locale(...)),
        ];
    }

    /**
     * Bundle-configured locale override, or null to fall back to the request locale.
     */
    public function locale(): ?string
    {
        return $this->locale;
    }

    /**
     * @param array<string, mixed> $options
     */
    public function buttonClass(string $variant = 'outline', string $color = 'default', string $size = 'md', array $options = []): string
    {
        $icon = $options['icon'] ?? null;
        $loading = (bool) ($options['loading'] ?? false);
        $hasLeading = ($icon || $loading) && !\in_array($size, ['icon-sm', 'icon-md', 'icon', 'icon-lg'], true);

        return self::join([
            'relative inline-flex items-center font-medium rounded-default whitespace-nowrap transition-all duration-150',
            'focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-ui-bg-surface',
            'disabled:opacity-60 disabled:cursor-not-allowed disabled:pointer-events-none',
            self::buttonSize($size),
            $hasLeading ? self::iconPadding($size) : null,
            self::buttonVariant($variant, $color),
            self::focusRing($color),
            self::justify((string) ($options['justify'] ?? 'center')),
            ($options['full_width'] ?? false) ? 'w-full' : null,
            $loading ? 'cursor-wait' : null,
            $options['class'] ?? null,
        ]);
    }

    public function badgeClass(string $variant = 'soft', string $color = 'default', string $size = 'md'): string
    {
        $radius = 'pill' === $variant ? 'rounded-full' : 'rounded-default';
        $sizing = match ($size) {
            'xs' => 'h-5 px-1.5 text-xs leading-none gap-0.5',
            'sm' => 'px-1.5 py-0.5 text-xs gap-1',
            'lg' => 'px-2 py-1 text-sm gap-2',
            default => 'px-2 py-1 text-xs gap-1.5',
        };

        return self::join([
            'inline-flex items-center font-medium',
            $sizing,
            $radius,
            self::badgeColor($variant, $color),
        ]);
    }

    public function alertClass(string $variant, string $color): string
    {
        return self::join([
            'relative flex gap-3 rounded-default px-4 pt-2 pb-2.5 text-sm',
            self::alertColor($variant, $color),
        ]);
    }

    public function inputClass(string $size = 'md', bool $invalid = false, ?string $extra = null): string
    {
        $sizing = match ($size) {
            'sm' => 'px-2 py-0.5 text-base sm:text-sm min-h-7',
            'lg' => 'px-3 py-0.5 text-base sm:text-sm min-h-9',
            default => 'px-3 py-0.5 text-base sm:text-sm min-h-8',
        };

        return self::join([
            'e9li-control block w-full rounded-default transition-all duration-200 outline-none text-ui-input-text',
            'bg-ui-input-bg border border-ui-input-border placeholder:text-ui-input-placeholder',
            'focus-visible:ring-1 focus-visible:ring-ui-primary-500/20 focus-visible:border-ui-primary-500',
            'disabled:bg-ui-input-bg-disabled disabled:text-ui-input-text-disabled disabled:cursor-not-allowed',
            $sizing,
            $invalid ? 'border-ui-error-border' : null,
            $extra,
        ]);
    }

    public function iconClass(string $size): string
    {
        return match ($size) {
            'icon-sm', 'sm' => 'size-4 shrink-0',
            'lg', 'icon-md', 'icon', 'icon-lg' => 'size-5 shrink-0',
            default => 'size-4 shrink-0',
        };
    }

    public function tabClass(bool $active): string
    {
        return self::join([
            'inline-flex items-center min-h-8 px-3 text-sm border-b-2 -mb-px transition-colors',
            'focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ui-primary-500/20',
            $active
                ? 'border-ui-tab-border-active text-ui-tab-text-active font-medium'
                : 'border-transparent text-ui-tab-text-inactive hover:text-ui-tab-text-hover',
        ]);
    }

    private static function buttonSize(string $size): string
    {
        return match ($size) {
            'sm' => 'h-7 px-2 text-sm gap-1.5',
            'lg' => 'h-9 px-4.5 text-sm gap-2',
            'icon-sm' => 'size-7',
            'icon-md', 'icon' => 'size-8',
            'icon-lg' => 'size-8',
            default => 'h-8 px-3 text-sm gap-2',
        };
    }

    private static function iconPadding(string $size): string
    {
        return match ($size) {
            'sm' => 'pl-1.5',
            'lg' => 'pl-3.5',
            default => 'pl-2.5',
        };
    }

    private static function justify(string $justify): string
    {
        return match ($justify) {
            'between' => 'justify-between',
            'start' => 'justify-start',
            'end' => 'justify-end',
            default => 'justify-center',
        };
    }

    private static function focusRing(string $color): string
    {
        return match ($color) {
            'primary' => 'focus-visible:ring-ui-primary-500',
            'danger' => 'focus-visible:ring-ui-danger-500',
            'warning' => 'focus-visible:ring-ui-warning-500',
            'success' => 'focus-visible:ring-ui-success-500',
            'info' => 'focus-visible:ring-ui-info-500',
            'muted' => 'focus-visible:ring-ui-neutral-300',
            default => 'focus-visible:ring-ui-neutral-500',
        };
    }

    private static function buttonVariant(string $variant, string $color): string
    {
        $map = [
            'solid' => [
                'default' => 'bg-ui-neutral-600 text-ui-text-on-neutral-solid border border-ui-neutral-700 hover:bg-ui-neutral-800 hover:border-ui-neutral-800 active:bg-ui-neutral-900 active:border-ui-neutral-900',
                'muted' => 'bg-ui-neutral-600 text-ui-text-on-neutral-solid border border-ui-neutral-700 hover:bg-ui-neutral-800 hover:border-ui-neutral-800 active:bg-ui-neutral-900 active:border-ui-neutral-900',
                'primary' => 'bg-ui-primary-600 text-ui-text-on-primary-solid border border-ui-primary-700 hover:bg-ui-primary-800 hover:border-ui-primary-800 active:bg-ui-primary-900 active:border-ui-primary-900',
                'danger' => 'bg-ui-danger-600 text-ui-text-on-danger-solid border border-ui-danger-700 hover:bg-ui-danger-800 hover:border-ui-danger-800 active:bg-ui-danger-900 active:border-ui-danger-900',
                'warning' => 'bg-ui-warning-500 text-ui-text-on-warning-solid border border-ui-warning-600 hover:bg-ui-warning-700 hover:border-ui-warning-700 active:bg-ui-warning-800 active:border-ui-warning-800',
                'success' => 'bg-ui-success-600 text-ui-text-on-success-solid border border-ui-success-700 hover:bg-ui-success-800 hover:border-ui-success-800 active:bg-ui-success-900 active:border-ui-success-900',
                'info' => 'bg-ui-info-600 text-ui-text-on-info-solid border border-ui-info-700 hover:bg-ui-info-800 hover:border-ui-info-800 active:bg-ui-info-900 active:border-ui-info-900',
            ],
            'soft' => [
                'default' => 'bg-ui-bg-subtle text-ui-text-subtle border border-transparent hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'muted' => 'bg-ui-bg-subtle text-ui-text-muted border border-transparent hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'primary' => 'bg-ui-primary-100 text-ui-primary-700 border border-transparent hover:bg-ui-primary-200 active:bg-ui-primary-200',
                'danger' => 'bg-ui-danger-100 text-ui-danger-700 border border-transparent hover:bg-ui-danger-200 active:bg-ui-danger-200',
                'warning' => 'bg-ui-warning-100 text-ui-warning-700 border border-transparent hover:bg-ui-warning-200 active:bg-ui-warning-200',
                'success' => 'bg-ui-success-100 text-ui-success-700 border border-transparent hover:bg-ui-success-200 active:bg-ui-success-200',
                'info' => 'bg-ui-info-100 text-ui-info-700 border border-transparent hover:bg-ui-info-200 active:bg-ui-info-200',
            ],
            'outline' => [
                'default' => 'bg-ui-bg-page text-ui-text-default border border-ui-border-default hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'muted' => 'bg-ui-bg-page text-ui-text-muted border border-ui-border-default hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'primary' => 'bg-ui-bg-page text-ui-primary-600 border border-ui-primary-300 hover:bg-ui-primary-200 active:bg-ui-primary-200',
                'danger' => 'bg-ui-bg-page text-ui-danger-600 border border-ui-danger-300 hover:bg-ui-danger-200 active:bg-ui-danger-200',
                'warning' => 'bg-ui-bg-page text-ui-warning-600 border border-ui-warning-300 hover:bg-ui-warning-200 active:bg-ui-warning-200',
                'success' => 'bg-ui-bg-page text-ui-success-600 border border-ui-success-300 hover:bg-ui-success-200 active:bg-ui-success-200',
                'info' => 'bg-ui-bg-page text-ui-info-600 border border-ui-info-300 hover:bg-ui-info-200 active:bg-ui-info-200',
            ],
            'dashed' => [
                'default' => 'bg-transparent text-ui-text-default border border-dashed border-ui-border-default hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'muted' => 'bg-transparent text-ui-text-muted border border-dashed border-ui-border-default hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'primary' => 'bg-transparent text-ui-primary-600 border border-dashed border-ui-primary-300 hover:bg-ui-primary-200',
                'danger' => 'bg-transparent text-ui-danger-600 border border-dashed border-ui-danger-300 hover:bg-ui-danger-200',
                'warning' => 'bg-transparent text-ui-warning-600 border border-dashed border-ui-warning-300 hover:bg-ui-warning-200',
                'success' => 'bg-transparent text-ui-success-600 border border-dashed border-ui-success-300 hover:bg-ui-success-200',
                'info' => 'bg-transparent text-ui-info-600 border border-dashed border-ui-info-300 hover:bg-ui-info-200',
            ],
            'ghost' => [
                'default' => 'bg-transparent text-ui-text-default border border-transparent hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'muted' => 'bg-transparent text-ui-text-muted border border-transparent hover:bg-ui-neutral-200 active:bg-ui-neutral-300',
                'primary' => 'bg-transparent text-ui-primary-600 border border-transparent hover:bg-ui-primary-200 active:bg-ui-primary-200',
                'danger' => 'bg-transparent text-ui-danger-600 border border-transparent hover:bg-ui-danger-200 active:bg-ui-danger-200',
                'warning' => 'bg-transparent text-ui-warning-600 border border-transparent hover:bg-ui-warning-200 active:bg-ui-warning-200',
                'success' => 'bg-transparent text-ui-success-600 border border-transparent hover:bg-ui-success-200 active:bg-ui-success-200',
                'info' => 'bg-transparent text-ui-info-600 border border-transparent hover:bg-ui-info-200 active:bg-ui-info-200',
            ],
        ];

        return $map[$variant][$color]
            ?? $map[$variant]['default']
            ?? 'bg-ui-bg-surface text-ui-text-default border border-ui-border-default hover:bg-ui-bg-hover';
    }

    private static function badgeColor(string $variant, string $color): string
    {
        if ('solid' === $variant) {
            return match ($color) {
                'primary' => 'bg-ui-primary-600 text-ui-text-on-primary-solid',
                'danger' => 'bg-ui-danger-600 text-ui-text-on-danger-solid',
                'warning' => 'bg-ui-warning-500 text-ui-text-on-warning-solid',
                'success' => 'bg-ui-success-600 text-ui-text-on-success-solid',
                'info' => 'bg-ui-info-600 text-ui-text-on-info-solid',
                default => 'bg-ui-neutral-600 text-ui-text-on-neutral-solid',
            };
        }
        if ('outline' === $variant) {
            return match ($color) {
                'primary' => 'text-ui-primary-600 border border-ui-primary-300',
                'danger' => 'text-ui-danger-600 border border-ui-danger-300',
                'warning' => 'text-ui-warning-600 border border-ui-warning-300',
                'success' => 'text-ui-success-600 border border-ui-success-300',
                'info' => 'text-ui-info-600 border border-ui-info-300',
                default => 'text-ui-text-default border border-ui-border-default',
            };
        }

        return match ($color) {
            'primary' => 'bg-ui-primary-100 text-ui-primary-700',
            'danger' => 'bg-ui-danger-100 text-ui-danger-700',
            'warning' => 'bg-ui-warning-100 text-ui-warning-700',
            'success' => 'bg-ui-success-100 text-ui-success-700',
            'info' => 'bg-ui-info-100 text-ui-info-700',
            default => 'bg-ui-bg-subtle text-ui-text-muted',
        };
    }

    private static function alertColor(string $variant, string $color): string
    {
        if ('outline' === $variant) {
            return match ($color) {
                'primary' => 'bg-ui-bg-surface text-ui-primary-700 border border-ui-primary-300',
                'danger' => 'bg-ui-bg-surface text-ui-danger-700 border border-ui-danger-300',
                'success' => 'bg-ui-bg-surface text-ui-success-700 border border-ui-success-300',
                'info' => 'bg-ui-bg-surface text-ui-info-700 border border-ui-info-300',
                'warning' => 'bg-ui-bg-surface text-ui-warning-700 border border-ui-warning-300',
                default => 'bg-ui-bg-surface text-ui-text-muted border border-ui-border-default',
            };
        }
        if ('solid' === $variant) {
            return match ($color) {
                'primary' => 'bg-ui-primary-600 text-ui-text-on-primary-solid',
                'danger' => 'bg-ui-danger-600 text-ui-text-on-danger-solid',
                'success' => 'bg-ui-success-600 text-ui-text-on-success-solid',
                'info' => 'bg-ui-info-600 text-ui-text-on-info-solid',
                'warning' => 'bg-ui-warning-500 text-ui-text-on-warning-solid',
                default => 'bg-ui-neutral-800 text-ui-text-on-neutral-solid',
            };
        }

        return match ($color) {
            'primary' => 'bg-ui-primary-50 text-ui-primary-800 border border-ui-primary-200',
            'danger' => 'bg-ui-danger-50 text-ui-danger-800 border border-ui-danger-200',
            'success' => 'bg-ui-success-50 text-ui-success-800 border border-ui-success-200',
            'info' => 'bg-ui-info-50 text-ui-info-800 border border-ui-info-200',
            'warning' => 'bg-ui-warning-50 text-ui-warning-800 border border-ui-warning-200',
            default => 'bg-ui-bg-subtle text-ui-text-default border border-ui-border-muted',
        };
    }

    /** @param list<string|null|false> $parts */
    private static function join(array $parts): string
    {
        $kept = [];
        foreach ($parts as $part) {
            if (\is_string($part) && '' !== trim($part)) {
                $kept[] = trim($part);
            }
        }

        return implode(' ', $kept);
    }
}
