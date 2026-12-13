# Theming

`E9li\UxToolkit\Theme\Theme` builds the `:root` / `.dark` CSS block from
Tailwind palette names or custom hex ramps. A host app pastes the generated
CSS after importing `assets/styles/e9li-ux.css`.

## Spec shape

```php
$spec = [
    'palettes' => [
        // "tailwind" mode references the Tailwind v4 palette directly:
        'primary' => ['mode' => 'tailwind', 'value' => 'blue'],
        // "custom" mode builds an OKLCH ramp anchored on the hex:
        'neutral' => ['mode' => 'custom', 'hex' => '#737373'],
    ],
    'radius' => '0.25rem',        // --ui-radius-default
    'font_size_base' => '100%',   // base font size
    'font_family' => '',          // empty keeps the system stack
    'variables' => [],            // layer-2 overrides, e.g. ['--ui-bg-page' => 'neutral-50']
    'dark' => null,               // optional per-key dark overrides
];

$css = (new \E9li\UxToolkit\Theme\Theme())->toCss($spec);
```

Palette keys: `primary`, `success`, `warning`, `danger`, `info`, `neutral`
(`Theme::PALETTE_KEYS`). Tailwind palette names: `Theme::TAILWIND_PALETTES`.

Steps generated per palette: `50, 100, …, 950` (`Theme::STEPS`), exposed as
`--ui-<key>-<step>` and consumed by the component classes
(`bg-ui-primary-600`, `text-ui-text-muted`, …).

## Dark mode

When `dark` overrides are present, `toCss()` emits a `.dark` block. The
`e9li--ux-toolkit--dark-mode` Stimulus controller toggles the class on the
root element:

```twig
<body data-controller="e9li--ux-toolkit--dark-mode">
    <button data-action="e9li--ux-toolkit--dark-mode#toggle">Toggle</button>
</body>
```

## Live editor

The [`ThemeBuilder` Live Component](live-components.md#themebuilder-e9lithemebuilder) edits the
spec interactively; the showcase app hosts it at `/theme-builder`.

## PHP API

```php
use E9li\UxToolkit\Theme\Theme;

$theme = new Theme();

$theme->shades('#3b82f6');   // array<int, string> step => oklch()
$theme->toCss($spec);        // full :root / .dark block
```
