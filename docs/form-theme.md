# Form theme

The theme at `templates/form/e9li_theme.html.twig` builds on
`form_div_layout.html.twig`: it keeps Symfony's block structure, label
humanizing, translation handling, `aria-describedby`/`aria-invalid` wiring,
and choice optgroups, and layers e9li styling on top.

## Enabling

Globally, via bundle config:

```yaml
# config/packages/e9li_ux_toolkit.yaml
e9li_ux_toolkit:
    form_theme: true
```

Per form, in Twig:

```twig
{% form_theme form '@e9li/form/e9li_theme.html.twig' %}
```

## What the theme renders

| Block | Output |
| --- | --- |
| `form_row` | Label above the widget, help and errors below, in a `flex flex-col` wrapper. `row_attr.class` is preserved. |
| `form_label` | Styled `<label>`; a red asterisk is appended for required fields (suppressed for buttons). |
| `form_help` | Description paragraph with `id="{{ id }}_help"`. |
| `form_errors` | Error list with `role="alert"` and per-item ids (`{{ id }}_error{{ n }}`), wired into `aria-describedby` by the core `form_row`. |
| `form_widget_simple` | Native input with e9li control classes; invalid state adds `data-invalid` + `aria-invalid`. |
| `textarea_widget` | Same styling, taller padding. |
| `choice_widget_collapsed` | Native `<select>` with chevron icon; everything from the core block (optgroups, preferred choices, `choice_attr`, translation domains) is preserved via `parent()`. |
| `choice_widget_expanded` | Radios/checkboxes stacked with inline labels, translated via `choice_translation_domain`. |
| `checkbox_row` | Inline checkbox + label with help and errors. |
| `radio_widget` / `checkbox_widget` | Native inputs with e9li accent classes. |
| `submit_widget` | Solid primary button; label runs through `form_label_content` (translation included). |
| `file_widget` | The `FileUpload` drop zone. |
| `e9li_*_widget` | One block per [e9li form type](form-types.md). |

## Control size

Every field accepts the `e9li_size` option:

```php
$builder->add('name', TextType::class, ['e9li_size' => 'lg']);
```

The default comes from the bundle's `default_size` config (`md`).

## Rendering individual parts

Because `form_label`, `form_errors`, and `form_help` are real styled blocks
(not no-ops), you can compose rows by hand:

```twig
{{ form_label(form.name) }}
{{ form_widget(form.name) }}
{{ form_errors(form.name) }}
```

## Extending the theme

Register your own theme after the e9li theme and override single blocks:

```yaml
# config/packages/twig.yaml
twig:
    form_themes:
        - '@e9li/form/e9li_theme.html.twig'
        - 'form/my_theme.html.twig'
```

```twig
{# templates/form/my_theme.html.twig #}
{% use '@e9li/form/e9li_theme.html.twig' %}

{%- block e9li_otp_widget -%}
    {# your variant #}
{%- endblock -%}
```

## Keeping the app theme

When `form_theme` is false (the default), nothing is applied globally. Your
existing theme keeps full control; opt in per form or per block with
`{% form_theme form '@e9li/form/e9li_theme.html.twig' %}`, or reuse the class
builders directly:

```twig
<input class="{{ e9li_input_class('md', errors is not empty) }}">
```
