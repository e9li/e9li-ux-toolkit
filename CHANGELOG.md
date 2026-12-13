# Changelog

## 0.2.2 — Unreleased

- Preserve signed, grouped and higher-precision money values when editing and resubmitting forms.
- Keep cards in place on invalid Kanban moves and render table actions in the current row.
- Handle Symfony locale identifiers in pickers, nested and preferred choices in searchable fields, and custom tag separators.
- Forward HTML attributes, preserve form help and error associations, and fix disabled controls and keyboard focus.
- Synchronize color picker values, clean up controller listeners and translate remaining control and theme editor labels.
- Fix dropdown rendering with newer Symfony UX versions and make the showcase and browser tests reproducible.

Applications that copied recipes should compare their local templates with the
updated originals. The file upload ID now identifies the file input; the color
picker keeps its hidden input ID and labels the corresponding `_trigger` button.
