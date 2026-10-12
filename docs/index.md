# e9li UX Toolkit documentation

Symfony 8 design system: Twig components, Stimulus behaviour, Live Components,
UX Icons, form types, and an opt-in form theme. Requires PHP 8.4, Symfony 8.0+,
and Tailwind CSS v4.

## Contents

- [Installation](installation.md) — package setup, CSS, Tailwind sources
- [Form types](form-types.md) — all 12 types with options and examples
- [Form theme](form-theme.md) — opt-in theme, layout, extending
- [Components](components.md) — the `<twig:e9li:*>` kit
- [Live Components](live-components.md) — Kanban, SearchableSelectLive, ThemeBuilder
- [Theming](theming.md) — palettes, tokens, dark mode
- [Translations](translations.md) — `e9li_ux_toolkit` domain keys
- [Extending](extending.md) — custom components, controllers, kits
- [Upgrading](upgrading.md) — 0.1 → 0.2 migration guide

## Quickstart

```shell
composer require e9li/ux-toolkit
```

```css
/* assets/styles/app.css, after Tailwind */
@import "tailwindcss";
@import "../../vendor/e9li/ux-toolkit/assets/styles/e9li-ux.css";

@source "../../vendor/e9li/ux-toolkit";
@source "../..";
```

```twig
<twig:e9li:Button variant="solid" color="primary">Save</twig:e9li:Button>
```

## Package layout

| Path | Role |
| --- | --- |
| `templates/components` | Canonical `<twig:e9li:*>` components |
| `assets/controllers` | Stimulus behaviour |
| `assets/styles/e9li-ux.css` | Tokens and component CSS |
| `icons` | UX Icons set `e9li` |
| `src/Form/Type` | Form types |
| `src/Form/Extension` | Form type extensions (`FormTypeExtension` for `e9li_size`, deprecated searchable choice extension) |
| `src/Form/DataTransformer` | Data transformers used by the types |
| `src/Theme` | Palette ramps and generated CSS |
| `src/Twig/Component` | Live Components |
| `src/Twig/Extension` | Twig class builders (`e9li_input_class`, …) |
| `templates/form/e9li_theme.html.twig` | Opt-in form theme |
| `translations` | `e9li_ux_toolkit` domain: en, de, de_CH, fr, it |

The repository root is also a UX Toolkit kit. `php bin/sync-recipes.php`
refreshes the depth-1 recipe directories from `templates/components`. Never
edit a recipe by hand.

## Showcase

`showcase/` is a Symfony app used to exercise the library. It is not part of
the Composer package.

```shell
cd showcase
symfony serve --port=4101
```

- `/` component showcase
- `/theme-builder` live theme builder
- `/preview` iframe canvas
- `/forms` Symfony form using the e9li form theme and all form types

## Tests

```shell
composer install
./vendor/bin/phpunit
```

Browser tests cover every showcase section, the form page, and the theme
builder. The showcase server has to be running on port 4101.

```shell
cd showcase && symfony serve --port=4101
cd e2e && npm install && npm test
```
