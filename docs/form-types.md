# Form types

All types live in `E9li\UxToolkit\Form\Type`. Each renders the matching e9li
control through the [form theme](form-theme.md) and transforms submitted data
into a typed model value.

Every type also accepts the global `e9li_size` option (`sm`, `md`, `lg`)
registered by `FormTypeExtension`; it falls back to the bundle's
`default_size` configuration.

```php
use E9li\UxToolkit\Form\Type\MoneyType;

$builder->add('price', MoneyType::class, [
    'e9li_size' => 'sm',
]);
```

## ColorPickerType

Hex color with a swatch popover.

- Parent: `TextType`
- Block prefix: `e9li_color`
- Data: `string` (`#rrggbb`)
- Default constraint: `Regex('/^#[0-9a-fA-F]{6}$/')` (skipped when empty)
- `empty_data`: `#000000`

```php
$builder->add('accent', ColorPickerType::class, ['data' => '#3b82f6']);
```

## DatePickerType

Single-text date with a calendar popover.

- Parent: `DateType` (locked to `widget: single_text`)
- Block prefix: `e9li_date`
- Data: `\DateTimeImmutable`
- Defaults: `html5: false`, `format: 'yyyy-MM-dd'`

```php
$builder->add('startsAt', DatePickerType::class);
```

## MoneyType

Localized amount with a currency prefix. Built on Symfony's `MoneyType`.

- Parent: `Symfony\Component\Form\Extension\Core\Type\MoneyType`
- Block prefix: `e9li_money`
- Data: `int` cents (defaults: `input: integer`, `divisor: 100`)

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `currency` | string | `CHF` | ISO 4217; shown as the input prefix |
| `input` | string | `integer` | `integer`, `float`, or `string` |
| `divisor` | int | `100` | Model units per displayed unit |
| `scale` | int | `2` | Decimal places |
| `grouping` | bool | `false` | Locale-specific thousands separator. Grouped inputs pass through unchanged to Symfony. |

```php
// getData() returns 120050
$builder->add('price', MoneyType::class, ['currency' => 'EUR']);

// Float instead of cents:
$builder->add('rate', MoneyType::class, ['input' => 'float', 'divisor' => 1]);
```

## OtpType

One-time code rendered as individual digit boxes.

- Parent: `TextType`
- Block prefix: `e9li_otp`
- Data: `string`, digits only (`OtpToDigitsTransformer` strips separators and truncates to `length`)
- Default constraint: `Regex('#^\d{length}$#')` (skipped when empty)

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `length` | int | `6` | 4–10 digits |

```php
$builder->add('code', OtpType::class, ['length' => 8]);
```

## PhoneType

Phone number with input masking, normalized towards E.164 on submit.

- Parent: `TelType`
- Block prefix: `e9li_phone`
- Data: `string` (`+41790000000` when a region is set or the number is international)

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `region` | string\|null | `null` | ISO 3166-1 alpha-2; national numbers with a leading `0` are expanded to the country dial code. Supported: CH, LI, DE, AT, FR, IT, GB, US, CA, ES, PT, NL, BE, LU, PL, CZ, SE, NO, DK, FI, IE, GR, JP, AU, NZ |

The built-in normalizer is intentionally lightweight. Install
`giggsey/libphonenumber-for-php` and attach your own transformer when you need
full validation.

```php
$builder->add('phone', PhoneType::class, ['region' => 'CH']);
```

## RichTextType

Rich text editor (contenteditable) backed by a hidden textarea.

- Parent: `TextareaType`
- Block prefix: `e9li_richtext`
- Data: `string` HTML, sanitized on submit

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `purify` | bool | `true` | Sanitize submitted HTML |
| `allowed_tags` | string[] | see `RichTextSanitizerTransformer::DEFAULT_ALLOWED_TAGS` | Tag allowlist |

Sanitization uses HTMLPurifier when `ezyang/htmlpurifier` is installed and
falls back to `strip_tags()` (with `<script>`/`<style>` removal) otherwise.

```php
$builder->add('notes', RichTextType::class, ['required' => false]);
```

## TimePickerType

Single-text time with an hour/minute popover.

- Parent: `TimeType` (locked to `widget: single_text`)
- Block prefix: `e9li_time`
- Data: `string` in `H:i` format (`input_format: 'H:i'`, `input: string`)
- Defaults: `html5: false`, `with_seconds: false`

```php
$builder->add('opensAt', TimePickerType::class);
```

## SwitchType

Checkbox rendered as a switch. Data semantics are identical to `CheckboxType`.

- Parent: `CheckboxType`
- Block prefix: `e9li_switch`
- Data: `bool`

```php
$builder->add('newsletter', SwitchType::class, ['required' => false]);
```

## RadioGroupType

Single-select choice rendered as the e9li radio group.

- Parent: `ChoiceType` (locked to `expanded: true`, `multiple: false`)
- Block prefix: `e9li_radio_group`
- Data: the selected choice value

```php
$builder->add('role', RadioGroupType::class, [
    'choices' => ['Admin' => 'admin', 'Editor' => 'editor'],
]);
```

## SearchableChoiceType

Single-select choice with a client-side search popover.

- Parent: `ChoiceType` (locked to `expanded: false`, `multiple: false`)
- Block prefix: `e9li_searchable_choice`
- Data: the selected choice value

Grouped choices (optgroups) are flattened; preferred choices come first
without duplicates. Group labels are not rendered.
For server-side filtering of a supplied list, use the
[`SearchableSelectLive` component](live-components.md) directly.

```php
$builder->add('country', SearchableChoiceType::class, [
    'placeholder' => 'Search countries',
    'choices' => ['Switzerland' => 'ch', 'Germany' => 'de'],
]);
```

> Deprecated: the `e9li_searchable` option on `ChoiceType`
> (`SearchableChoiceTypeExtension`) still works in 0.2 but triggers a
> deprecation. Use this type instead.

## TagInputType

Tag editor with chips and a text input. Submits a separator-joined string.

- Parent: `TextType`
- Block prefix: `e9li_tag_input`
- Data: `list<string>` (`TagListTransformer` trims, deduplicates, drops empties)

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `separator` | string | `,` | Joins the hidden value; also used by the Stimulus controller |

```php
$builder->add('skills', TagInputType::class, ['data' => ['design', 'symfony']]);
```

## FileUploadType

File input rendered as a drag-and-drop zone.

- Parent: `FileType`
- Block prefix: `e9li_file_upload`
- Data: `UploadedFile` or `list<UploadedFile>` with `multiple: true`

| Option | Type | Default | Notes |
| --- | --- | --- | --- |
| `accept` | string\|string[]\|null | `null` | MIME types or extensions |
| `multiple` | bool | `false` | Standard `FileType` option |

Validation belongs in `constraints` (`File`, `Image`, `All`):

```php
use Symfony\Component\Validator\Constraints\File;

$builder->add('attachment', FileUploadType::class, [
    'accept' => ['image/png', 'image/jpeg'],
    'constraints' => [new File(maxSize: '2M')],
]);
```
