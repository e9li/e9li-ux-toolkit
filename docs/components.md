# Components

Anonymous Twig components and [Live Components](live-components.md) use the
`e9li` namespace. Their templates live in `templates/components`:

```twig
<twig:e9li:Button variant="solid" color="primary">Save</twig:e9li:Button>
```

Every component forwards extra HTML attributes (`data-*`, `aria-*`, `class`)
to its root or control element via the `attributes` bag.

Run the [showcase](index.md#showcase) to try the components or browse the
[Twig examples](../showcase/templates/showcase/examples/) directly.

## Actions

### Button

`variant` (`outline`|`solid`|`soft`|`dashed`|`ghost`), `color`
(`default`|`muted`|`primary`|`danger`|`warning`|`success`|`info`), `size`
(`sm`|`md`|`lg`|`icon-sm`|`icon-md`|`icon`|`icon-lg`), `type`, `href` (renders
`<a>`), `icon`, `iconTrailing`, `loading`, `disabled`, `fullWidth`, `justify`,
`ariaLabel`.

### ButtonGroup

Container block for a row of buttons.

### Composer

Message textarea with submit shortcut. Props: `name`, `value`, `placeholder`,
`submit` (`mod-enter`|`enter`). Blocks: `leading`.

## Data display

### Avatar

`name` (initials fallback), `src`, `size` (`xs`–`xl`), `color`
(`auto`|`primary`|`success`|`warning`|`danger`|`info`), `circle`, `alt`.

### AvatarGroup

Stacked avatars; block `content`.

### Badge

`variant` (`soft`|`solid`|`outline`|`pill`), `color`, `size` (`xs`–`lg`).

### Card

`variant` (`default`|`muted`|`soft`|`outline`|`filled`), `size`, `body`,
`divider`. Blocks: `content` (plus nested `Card/*` templates for header,
footer).

### Icon

`name` (required, from the [e9li icon set](../icons/)), `class` (default `size-5`).

### Table

`columns` (`[{label, key}]`), `rows` (array of maps). When supplied, the
`actions` block renders inside each row with access to `row` and `loop`.

### Pagination

`page`, `totalPages`, `route`, `routeParams`. Without `route`, provide the
`content` block with your own links.

### Credential

API-key style readout with copy button. Props: `value`, `label`.

## Feedback

### Alert

`color`, `variant` (`soft`|`outline`|`solid`), `title`, `icon`, `closeable`.

### Loading

Spinner with label. Props: `label`.

### Progress

`value` (null = indeterminate), `max`, `label`.

### Tooltip

`text`, `position` (`top`|`bottom`|`left`|`right`). Wraps the `content` block.

## Navigation

### Navbar / NavGroup / NavLink

`Navbar` has `brand` and `content` blocks. `NavGroup`: `label`, `icon`, `open`.
`NavLink`: `href`, `active`, `icon`.

### Breadcrumbs

`items`: `[{label, href?}]`. Last item is marked `aria-current="page"`.

### Tabs / Tab / TabPanel

`Tabs`: `active` value. `Tab`: `value`, optional `href` (link instead of tab
button), `active`, `icon`. `TabPanel`: `value`.

## Overlays

### Modal

Native `<dialog>`. Props: `id`, `title`, `open`, `size` (`sm`–`2xl`, `full`),
`color`. Blocks: `trigger`, `header`, `content`.

### Sheet

Side panel (`<dialog>`). Props: `id`, `title`, `placement`
(`right`|`left`|`top`|`bottom`), `open`. Blocks: `trigger`, `content`.

### Dropdown / DropdownItem

Popover menu. `Dropdown`: `label`, `position`, `align`, `flip`, `icon`.
`DropdownItem`: `href`, `icon`, `danger`.

### Command / CommandItem

Command palette (`<dialog>`) with client-side filtering. `Command`: `id`,
`placeholder`. `CommandItem`: `href`, `icon`, `keywords`, `kbd`.

## Forms

Common props include `id`, `name`, `label`, `errors` (list of strings),
`size`, `disabled`, `required` and `bare` (skip the `Field` wrapper).
The [form theme](form-theme.md) renders these components for Symfony forms.

| Component | Extra props | Stimulus controller |
| --- | --- | --- |
| `Field` | `hideLabel`, `description`, `required` | — |
| `Input` | `type`, `placeholder`, `readonly`, `iconLeading`, `iconTrailing` | — |
| `Textarea` | `rows`, `placeholder` | — |
| `Select` | `options`, `value`, `placeholder` | — |
| `SearchableSelect` | `options`, `value`, `placeholder` | `e9li--ux-toolkit--searchable-select` |
| `Checkbox` | `value`, `checked`, `indeterminate`, `description` | — |
| `Switch` | `checked`, `description`, `size` | — |
| `Radio` | `options`, `value`, `description`, `disabled` | — |
| `PhoneInput` | `value` | `e9li--ux-toolkit--mask` (kind `phone`) |
| `MoneyInput` | `value`, `currency` | `e9li--ux-toolkit--mask` (kind `money`) |
| `OtpInput` | `value`, `length` | `e9li--ux-toolkit--otp` |
| `Datepicker` | `value`, `description`, `locale` | `e9li--ux-toolkit--datepicker` |
| `Timepicker` | `value` | `e9li--ux-toolkit--timepicker` |
| `ColorPicker` | `value`, `variant` | `e9li--ux-toolkit--color-picker` |
| `RichText` | `value` | `e9li--ux-toolkit--rich-text` |
| `TagInput` | `value`, `placeholder`, `separator` | `e9li--ux-toolkit--tag-input` |
| `FileUpload` | `multiple`, `accept` | `e9li--ux-toolkit--file-upload` |
| `InputGroup` | `leading` and `content` blocks; [example](../showcase/templates/showcase/examples/input-group.html.twig) | — |

## Live Components

`Kanban`, `SearchableSelectLive`, and `ThemeBuilder` are Live Components; see
[live-components.md](live-components.md).

## Class builders

Templates can call the PHP class builders directly:

```twig
{{ e9li_button_class('solid', 'primary', 'md', { icon: 'check' }) }}
{{ e9li_badge_class('soft', 'success', 'md') }}
{{ e9li_alert_class('outline', 'danger') }}
{{ e9li_input_class('md', invalid, 'pl-8') }}
{{ e9li_icon_class('sm') }}
{{ e9li_tab_class(active) }}
{{ e9li_locale() }} {# bundle-configured locale override, or null #}
```
