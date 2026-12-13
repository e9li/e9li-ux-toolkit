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
- [Form types](docs/form-types.md) — 12 types: date, time, color, money in cents, OTP, phone, rich text, switch, radio group, searchable choice, tag input, file upload
- [Form theme](docs/form-theme.md) — opt-in, accessible, translatable
- [Components](docs/components.md)
- [Live Components](docs/live-components.md)
- [Theming](docs/theming.md)
- [Translations](docs/translations.md)
- [Extending](docs/extending.md)
- [Upgrading](docs/upgrading.md)
- [Changelog](CHANGELOG.md)

Machine-readable entry points for agents: [llms.txt](llms.txt) and
[llms-full.txt](llms-full.txt).

## Showcase

From a checkout, install the showcase dependencies and build its CSS first:

```shell
cd showcase
composer install
php bin/console tailwind:build
symfony serve --port=4101 --no-tls
```

- [Component showcase](http://127.0.0.1:4101/)
- [Symfony form with all e9li types](http://127.0.0.1:4101/forms)
- [Live theme builder](http://127.0.0.1:4101/theme-builder) and [preview](http://127.0.0.1:4101/preview)

Choose a component from the sidebar or mobile menu. You can share a direct link
to a section, such as [Buttons](http://127.0.0.1:4101/#buttons). Open **Show code**
below a preview and select **Copy** to reuse its Twig. Each preview and code
panel share one [example template](showcase/templates/showcase/examples/).

## Tests

From the repository root:

```shell
composer install
./vendor/bin/phpunit
php bin/sync-llms.php
```

After [setting up the showcase](#showcase), run the HTTP and browser tests
from the repository root. The browser tests require Node.js 20 or newer.
Playwright starts a local PHP server on port 4101 or reuses the running
showcase outside CI.

```shell
cd showcase
php bin/phpunit
cd ../e2e
npm ci
npx playwright install chromium
npm test
```

Set `E9LI_BASE_URL` to test a running server at another address or
`E9LI_BROWSER_PATH` to use a local Chromium executable.
