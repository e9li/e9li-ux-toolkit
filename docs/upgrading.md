# Upgrading

## 0.2.1 → 0.2.3

Rebuild your CSS and refresh the controller assets. If you copied recipes,
compare your overrides with `templates/components/` before merging changes.

Check any custom selectors:

- `FileUpload` now places `id` on the file input so the label targets the control.
- `ColorPicker` keeps `id` on its hidden value and adds `id_trigger` to the
  button (for example, `color_trigger` for `id="color"`).
- Client-side `SearchableSelect` results use the `option` role inside a listbox.

The [showcase redesign](index.md#showcase) requires no changes in consuming
applications. See the [changelog](../CHANGELOG.md) for the fixes in this patch.

## 0.1 → 0.2

### Namespaces

| Old | New |
| --- | --- |
| `E9li\UxToolkit\Form\SearchableChoiceExtension` | `E9li\UxToolkit\Form\Extension\SearchableChoiceTypeExtension` (deprecated; prefer `SearchableChoiceType`) |
| `E9li\UxToolkit\Twig\UiExtension` | `E9li\UxToolkit\Twig\Extension\UiExtension` |
| `E9li\UxToolkit\Twig\Components\*` | `E9li\UxToolkit\Twig\Component\*` |

Twig function names (`e9li_input_class`, …), component names
(`<twig:e9li:*>`), and Live Component names (`e9li:Kanban`, …) are unchanged —
templates keep working. Only PHP references need updating.

### `e9li_searchable` option deprecated

```php
// Before:
$builder->add('country', ChoiceType::class, ['e9li_searchable' => true, ...]);

// After:
use E9li\UxToolkit\Form\Type\SearchableChoiceType;
$builder->add('country', SearchableChoiceType::class, [...]);
```

The old option still works and triggers a deprecation. It will be removed in
0.3.0. The old `SearchableChoiceExtension` class remains as a deprecated
alias.

### MoneyType returns cents

`E9li\UxToolkit\Form\Type\MoneyType` now extends Symfony's `MoneyType` and
returns **integer cents** by default (`input: integer`, `divisor: 100`):

```php
// 0.1: getData() returned the raw string "1200.50"
// 0.2: getData() returns int 120050
```

To keep float amounts:

```php
$builder->add('rate', MoneyType::class, ['input' => 'float', 'divisor' => 1]);
```

The widget still shows the `currency` prefix (`CHF` by default).

### DatePickerType returns DateTimeImmutable

`input` changed from `string` to `datetime_immutable`. Submitted values must
match `yyyy-MM-dd` (unchanged).

### TimePickerType parent changed to TimeType

Data is now a string in `H:i` format (`input_format`), validated by Symfony.
Invalid times fail validation instead of passing through.

### New options and types

- Global `e9li_size` field option (`sm`|`md`|`lg`); bundle config
  `default_size` sets the default.
- New types: `SwitchType`, `RadioGroupType`, `SearchableChoiceType`,
  `TagInputType`, `FileUploadType`. See [form-types.md](form-types.md).
- New bundle config: `default_size`, `locale`.

### Form theme behaviour changes

- `form_label`, `form_errors`, and `form_help` are real styled blocks again
  (0.1 rendered them as no-ops inside `form_row`). Custom markup calling these
  functions now renders e9li-styled output.
- Submit labels are translated through the form's translation domain.
- The `ChoiceType` collapsed widget preserves optgroups, preferred choices,
  and per-choice attributes from the core block.
- Fields expose `aria-describedby` pointing at help/error elements, and
  invalid widgets carry `aria-invalid` + `data-invalid`.

### New required packages

`symfony/validator`, `symfony/intl`, and `symfony/deprecation-contracts` are
now hard requirements (previously transitive). No action needed with Composer.
