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
- [Upgrading](upgrading.md) — migration guide and 0.2.3 selector changes
- [Changelog](../CHANGELOG.md) — release notes

## Quickstart

Register the [private Composer repository](installation.md) first.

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

`showcase/` is a separate Symfony app. Its Composer path repository
symlinks the local toolkit checkout.

```shell
cd showcase
composer install
php bin/console tailwind:build
symfony serve --port=4101 --no-tls
```

- `/` component gallery with a collapsible sidebar and a mobile menu
- `/theme-builder` live theme builder
- `/preview` iframe canvas
- `/forms` Symfony form using the e9li form theme and all form types

Select a component to link to its section, for example
[Table](http://127.0.0.1:4101/#table). Each **Show code** panel displays the
Twig used for that preview. **Copy** copies the template, including any loops
and sample data. Examples that use `path()` reference the showcase routes;
use your application's route names when adapting them.

To edit a demo, change its [example template](../showcase/templates/showcase/examples/).
The [gallery index](../showcase/templates/showcase/index.html.twig) defines the
navigation groups, section IDs and example titles.

## Tests

From the repository root:

```shell
composer install
./vendor/bin/phpunit
```

After setting up the showcase, run `php bin/phpunit` in `showcase/` to check
the rendered previews and source panels. [Browser tests](../README.md#tests)
cover the gallery, form page and theme builder.
