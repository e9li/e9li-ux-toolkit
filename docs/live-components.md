# Live Components

Three Live Components ship with the package. All are registered automatically
through `symfony/ux-live-component`.

## Kanban (`e9li:Kanban`)

Drag-and-drop board. State is a list of columns with cards.

```twig
<twig:e9li:Kanban :columns="[
    { id: 'planned', title: 'Planned', cards: [{ id: 'a', title: 'Task A' }] },
    { id: 'doing', title: 'In progress', cards: [] },
]" />
```

Live props:

| Prop | Writable | Type |
| --- | --- | --- |
| `columns` | yes | `list<{id: string, title: string, cards: list<{id, title, body?}>}>` |

Live action: `move(id, to, index)` — invoked by the drag-and-drop controller.
Unknown card or column IDs leave the board untouched. The index is clamped to
the destination list after the card is removed.
The component is in-memory only; persist `columns` yourself (e.g. listen to
the action in a wrapper component).

## SearchableSelectLive (`e9li:SearchableSelectLive`)

Server-filtered select. The entire supplied list travels with the component
state and filtering happens in memory. Use bounded lists. For client-side
filtering in a form, use [`SearchableChoiceType`](form-types.md#searchablechoicetype).

```twig
<twig:e9li:SearchableSelectLive
    name="country"
    :options="countries"
    value="ch"
    label="Country"
    placeholder="Search countries"
/>
```

Live props: `query` (writable), `options`, `value` (writable), `name`,
`label`, `placeholder`.

Live action: `choose(value)`. A hidden input keeps `name`, so the field
submits with a normal form POST.

## ThemeBuilder (`e9li:ThemeBuilder`)

Editor for a [`Theme`](theming.md) spec with a live CSS preview.

```twig
<twig:e9li:ThemeBuilder previewUrl="{{ path('preview') }}" homeUrl="/" />
```

Live props: `spec` (writable JSON string), `dark` (writable), `previewUrl`,
`homeUrl`.

Helper methods exposed to the template: `css()`, `state()`, `palettes()`,
`tokenGroups()`.
