# Installation

## Requirements

- PHP 8.4 or newer
- Symfony 8.0 or newer
- Tailwind CSS v4

## Install the package

```shell
composer require e9li/ux-toolkit
```

Symfony Flex registers the bundle. If your app does not use Flex, add
`E9li\UxToolkit\E9liUxToolkitBundle::class` to `config/bundles.php`.

The package pulls in `symfony/ux-twig-component`, `symfony/ux-live-component`,
`symfony/ux-icons`, `symfony/stimulus-bundle`, `symfony/form`, and
`symfony/validator`.

## CSS

Import the stylesheet after Tailwind, and tell Tailwind to scan the package:

```css
@import "tailwindcss";
@import "../../vendor/e9li/ux-toolkit/assets/styles/e9li-ux.css";

@source "../../vendor/e9li/ux-toolkit";
@source "../..";
```

Adjust the relative paths to match your CSS file. The package stylesheet does
not import Tailwind.

## Assets

Stimulus controllers ship through the asset mapper under
`@e9li/ux-toolkit/controllers/...`. With `symfony/stimulus-bundle` they are
registered automatically; no `controllers.json` entry is needed.

## Icons

Icons use the `e9li` UX Icons set, registered by the bundle:

```twig
<twig:e9li:Icon name="check" />
```

## Optional bundle configuration

```yaml
# config/packages/e9li_ux_toolkit.yaml
e9li_ux_toolkit:
    # Apply the e9li form theme to every form. Default: false.
    # Leave off when the app has its own theme and opt in per template.
    form_theme: true

    # Default control size for fields rendered by the form theme: sm, md, lg.
    # Override per field with the "e9li_size" option. Default: md.
    default_size: md

    # Locale for the datepicker/timepicker controls.
    # Default: null (the request locale is used).
    locale: null
```

## Install a recipe

From a Symfony app, with this repository as the kit:

```shell
php bin/console ux:install button --kit=https://github.com/e9li/e9li-ux-toolkit:0.2.0
```

The recipe copies `templates/components/Button.html.twig` into your app. That
copy still calls `<twig:e9li:*>` and the PHP class helpers, so the Composer
package stays required. Stimulus controllers, icons, and CSS are not copied.
Copied files are not upgraded when the package changes.
