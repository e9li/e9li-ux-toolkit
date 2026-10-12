# Extending the toolkit

## Writing a kit component

Components are anonymous Twig components. The canonical templates live in
`templates/components`; `php bin/sync-recipes.php` mirrors them into the
depth-1 recipe directories. Edit the canonical file, never the recipe copy.

```twig
{# templates/components/Notice.html.twig #}
{%- props tone = 'info' -%}
<p class="rounded-default px-3 py-2 text-sm {{ tone == 'info' ? 'bg-ui-info-50 text-ui-info-800' : 'bg-ui-warning-50 text-ui-warning-800' }} {{ attributes.render('class') }}" {{ attributes.without('class') }}>
    {%- block content %}{% endblock -%}
</p>
```

Guidelines:

- Declare all props with `{% props %}` and defaults.
- Forward the `attributes` bag (`class` via `attributes.render('class')`, the
  rest via `attributes.without('class')`).
- Use semantic tokens (`--ui-*` classes), never raw Tailwind colors.
- Translate user-facing strings in the `e9li_ux_toolkit` domain (all five
  locales).
- Wrap form controls in `<twig:e9li:Field>` unless `bare` is set.

## Adding a Stimulus controller

1. Create `assets/controllers/<name>_controller.js`.
2. Use the `e9li--ux-toolkit--<name>` identifier in `data-controller`.
3. Reference it from the component template.
4. Run `composer update` in the consuming app (or `importmap:install`) so the
   asset mapper picks it up.

```js
import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["panel"];
    static values = { open: Boolean };

    toggle() { this.openValue = !this.openValue; }
}
```

## Writing a form type

```php
namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SkuType extends AbstractType
{
    public function getParent(): string
    {
        return TextType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['e9li_size' => 'md']);
    }

    public function getBlockPrefix(): string
    {
        return 'sku'; // theme block: sku_widget
    }
}
```

Then register a widget block in your form theme:

```twig
{%- block sku_widget -%}
    {%- set attr = attr|merge({class: (attr.class|default('') ~ ' font-mono')|trim}) -%}
    {{- block('form_widget_simple') -}}
{%- endblock -%}
```

See [form-theme.md](form-theme.md) for the blocks the e9li theme exposes.

## Live Components

Add `#[AsLiveComponent('e9li:Name', template: '...')]` to a class under
`src/Twig/Component` and it is autowired by the bundle. Keep state in
`#[LiveProp]` properties and mutations in `#[LiveAction]` methods.
