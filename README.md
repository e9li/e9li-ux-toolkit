# e9li UX Toolkit

Symfony 8 port of the [e9li UI](https://git.e9li.com/e9li/e9li_ui) design
system. Tokens, control scale, and behaviour implemented with Twig components,
Stimulus, UX Live Components, UX Icons, and Symfony form types.

Requires PHP 8.4, Symfony 8.0+, Tailwind CSS v4.

The package lives on the private e9li Git server, not Packagist. In each
consuming project, register the repository and give Composer SSH access, then:

```shell
composer require e9li/ux-toolkit
```

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "ssh://git@git.e9li.com/e9li/e9li-ux-toolkit.git"
        }
    ],
    "require": {
        "e9li/ux-toolkit": "^0.2"
    }
}
```

See [Installation](docs/installation.md) for the SSH and deploy-key setup.

```twig
<twig:e9li:Button variant="solid" color="primary">Save</twig:e9li:Button>
```

## Documentation

See [docs/index.md](docs/index.md):

- [Installation](docs/installation.md)
- [Form types](docs/form-types.md) — 12 types: datepicker, money in cents, OTP, phone, rich text, switch, radio group, searchable choice, tag input, file upload
- [Form theme](docs/form-theme.md) — opt-in, accessible, translatable
- [Components](docs/components.md)
- [Live Components](docs/live-components.md)
- [Theming](docs/theming.md)
- [Translations](docs/translations.md)
- [Extending](docs/extending.md)
- [Upgrading](docs/upgrading.md)

Machine-readable entry points for agents: [llms.txt](llms.txt) and
[llms-full.txt](llms-full.txt).

## Showcase

```shell
cd showcase
symfony serve --port=4101
```

- `/` component showcase
- `/forms` Symfony form with all e9li types
- `/theme-builder` live theme builder

## Tests

```shell
./vendor/bin/phpunit          # unit + form type tests
cd e2e && npm install && npm test   # browser tests (showcase on :4101)
```
