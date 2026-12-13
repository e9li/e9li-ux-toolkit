# Changelog

## 0.2.3 — 2026-12-13

Changes since `v0.2.1`, including the stabilization work from the untagged `0.2.2` build.

### Showcase

- Organize 54 previews into 40 sections with collapsible navigation, a mobile menu and direct links to each section.
- Show and copy the exact Twig template used to render each preview.
- Refresh the Symfony form demo and add regression tests for navigation, mobile layout and code copying.

### Toolkit fixes

- Preserve signed, grouped and higher-precision money values when editing and resubmitting forms.
- Keep cards in place on invalid Kanban moves and render table actions in the current row.
- Handle Symfony locale identifiers in pickers, nested and preferred choices in searchable fields, and custom tag separators.
- Forward HTML attributes, preserve form help and error associations, and fix disabled controls and keyboard focus.
- Synchronize color picker values, clean up controller listeners and translate remaining control and theme editor labels.
- Fix dropdown rendering with newer Symfony UX versions and defer date and time picker rendering until needed.

### Upgrading

If you copied recipes or use custom selectors for file uploads, color pickers
or searchable selects, see the [upgrade guide](docs/upgrading.md).
