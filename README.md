# e9li UX Toolkit

Symfony 8 port of the [e9li UI](https://git.e9li.com/e9li/e9li_ui) design system. The two libraries are independent: this package does not read Elixir or HEEx. It keeps the tokens, control scale, and behaviour, and implements them with Twig components, Stimulus, UX Live Components, UX Icons, and Symfony form types.

Requires PHP 8.4 and Symfony 8.0 or newer. See [INSTALL.md](INSTALL.md).

## Package layout

| Path | Role |
| --- | --- |
| `templates/components` | Canonical `<twig:e9li:*>` components |
| `assets/controllers` | Stimulus behaviour |
| `assets/styles/e9li-ux.css` | Tokens and component CSS. Import after Tailwind. |
| `icons` | UX Icons set `e9li` |
| `src/Form` | Form types and the searchable choice extension |
| `src/Theme` | Palette ramps and generated CSS |
| `templates/form/e9li_theme.html.twig` | Opt-in form theme |
| `translations` | `e9li_ux_toolkit` domain: en, de, de_CH, fr, it |

The repository root is also a UX Toolkit kit. `php bin/sync-recipes.php` refreshes the depth-1 recipe directories from `templates/components`. Do not edit a recipe by hand.

## Showcase

`showcase/` is a Symfony app used to exercise the library. It is not part of the Composer package.

```shell
cd showcase
symfony serve --port=4101
```

- `/` component showcase
- `/theme-builder` live theme builder
- `/preview` iframe canvas
- `/forms` Symfony form using the e9li form types

## Tests

Theme ramp unit tests:

```shell
composer install
./vendor/bin/phpunit
```

Browser tests cover every showcase section, the form page, and the theme builder. The showcase server has to be running on port 4101.

```shell
cd showcase && symfony serve --port=4101
cd e2e && npm install && npm test
```
