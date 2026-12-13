# Translations

The bundle ships translations in the `e9li_ux_toolkit` domain for `en`, `de`,
`de_CH`, `fr`, and `it`. The bundle prepends its `translations/` directory to
the translator, so the keys are available without configuration.

## Common keys

| Key | en | de | fr | it |
| --- | --- | --- | --- | --- |
| `dismiss` | Dismiss | Schliessen | Fermer | Chiudi |
| `close` | Close | Schliessen | Fermer | Chiudi |
| `search` | Search | Suchen | Rechercher | Cerca |
| `previous` | Previous | Zurück | Précédent | Precedente |
| `next` | Next | Weiter | Suivant | Successivo |
| `page_of` | Page %page% of %total% | Seite %page% von %total% | Page %page% sur %total% | Pagina %page% di %total% |
| `loading` | Loading | Wird geladen | Chargement | Caricamento |
| `no_results` | No results | Keine Treffer | Aucun résultat | Nessun risultato |
| `choose_date` | Choose a date | Datum wählen | Choisir une date | Scegli una data |
| `choose_time` | Choose a time | Uhrzeit wählen | Choisir une heure | Scegli un orario |
| `choose_color` | Choose a color | Farbe wählen | Choisir une couleur | Scegli un colore |
| `clear` | Clear | Leeren | Effacer | Cancella |
| `message` | Write a message | Nachricht schreiben | Écrire un message | Scrivi un messaggio |
| `send` | Send | Senden | Envoyer | Invia |
| `drop_files` | Drop files or click to browse | Dateien ablegen oder klicken | Déposez des fichiers ou cliquez | Rilascia i file o fai clic |
| `copy` | Copy | Kopieren | Copier | Copia |
| `command` | Command | Befehle | Commandes | Comandi |
| `add_tag` | Add a tag | Tag hinzufügen | Ajouter une étiquette | Aggiungi un tag |
| `digit` | Digit | Ziffer | Chiffre | Cifra |

For the complete list, including calendar controls, `remove_tag` (`%tag%`),
editor actions, clipboard feedback and the theme builder, see the
[English catalogue](../translations/e9li_ux_toolkit.en.yaml). `de_CH`
currently mirrors `de`.

## Overriding

Register your own translation file in the same domain; your app's translations
win over the bundle's:

```yaml
# translations/e9li_ux_toolkit.en.yaml
search: Find
```

## Field labels and messages

Form labels, help texts, placeholders, and validation messages are *not* part
of this domain — they follow Symfony's standard `translation_domain` and
`validators` mechanisms. The form theme translates labels via
`form_label_content`, choices via `choice_translation_domain`, and the submit
button label via the form's translation domain.
