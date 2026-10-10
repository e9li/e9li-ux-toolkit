# Getting started

e9li UX is a Symfony 8 design system. Install the Composer package for the runtime (CSS tokens, Twig components, Stimulus controllers, Live Components, form types, and icons). Recipes copy markup into your app when you want to own a template. Copied files are not upgraded when the package changes.

## Requirements

- PHP 8.4 or newer
- Symfony 8.0 or newer
- Tailwind CSS v4

## Install the package

```shell
composer require e9li/ux-toolkit
```

Import the stylesheet after Tailwind, and tell Tailwind to scan the package:

```css
@import "tailwindcss";
@import "../../vendor/e9li/ux-toolkit/assets/styles/e9li-ux.css";

@source "../../vendor/e9li/ux-toolkit";
@source "../..";
```

Adjust the relative paths to match your CSS file. The package stylesheet does not import Tailwind.

Use a component:

```twig
<twig:e9li:Button variant="solid" color="primary">Save</twig:e9li:Button>
```

Icons use the `e9li` UX Icons set:

```twig
<twig:e9li:Icon name="check" />
```

## Form theme

The form theme is off by default so it does not replace an application theme. Opt in for the whole app:

```yaml
# config/packages/e9li_ux_toolkit.yaml
e9li_ux_toolkit:
    form_theme: true
```

Or opt in for one template:

```twig
{% form_theme form '@e9li/form/e9li_theme.html.twig' %}
```

Custom types live in `E9li\UxToolkit\Form\Type`: `PhoneType`, `MoneyType`, `OtpType`, `DatePickerType`, `TimePickerType`, `ColorPickerType`, and `RichTextType`. A `ChoiceType` with `e9li_searchable: true` renders the searchable select.

## Install a recipe

From a Symfony app, with this repository as the kit:

```shell
php bin/console ux:install button --kit=https://github.com/e9li/e9li-ux-toolkit:0.1.0
```

The recipe copies `templates/components/Button.html.twig`. That copy still calls `<twig:e9li:*>` and the PHP class helpers, so the Composer package stays required. Stimulus, icons, and CSS are not copied.

## Theme

`E9li\UxToolkit\Theme` builds a `:root` / `.dark` block from Tailwind palette names or a custom hex ramp. The showcase theme builder at `/theme-builder` edits that spec and posts the CSS into the `/preview` iframe.
