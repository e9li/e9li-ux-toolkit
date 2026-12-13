# Installation

## Requirements

- PHP 8.4 or newer
- Symfony 8.0 or newer
- Tailwind CSS v4

## Install the package

The package is hosted on the private e9li Git server (`git.e9li.com`), not
Packagist, so registering it with Composer is a manual step in each project.
Add a `vcs` repository so Composer can resolve it:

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

Then require it as usual:

```shell
composer require e9li/ux-toolkit
```

### Authentication

Composer clones the source over SSH, so it uses the SSH key of whoever runs
`composer` — no password or token is written to `composer.json`.

- **Developers:** add each developer's public SSH key to their account on
  `git.e9li.com`, then `ssh -T git@git.e9li.com` to confirm the link.
- **CI runners and servers:** add a read-only SSH deploy key for this repository.

### Versioning

Version pinning comes from Git tags, not a registry — there is no Packagist
package. `^0.2` allows compatible `v0.2.*` tags.
To use a specific release, require the exact version of a published tag.

Symfony Flex registers the bundle. If your app does not use Flex, add
`E9li\UxToolkit\E9liUxToolkitBundle::class` to `config/bundles.php`.

The package pulls in `symfony/ux-twig-component`, `symfony/ux-live-component`,
`symfony/ux-icons`, `symfony/stimulus-bundle`, `symfony/form`, and
`symfony/validator`.

## CSS

Import the stylesheet after Tailwind, and tell Tailwind to scan the package:

```css
@import "tailwindcss";
@import "../../vendor/e9li/ux-toolkit/assets/styles/e9li-ux.css";

@source "../../vendor/e9li/ux-toolkit";
@source "../..";
```

Adjust the relative paths to match your CSS file. The package stylesheet does
not import Tailwind.

## Assets

Stimulus controllers ship through the asset mapper under
`@e9li/ux-toolkit/controllers/...`. The [showcase configuration](../showcase/assets/controllers.json)
lists the controllers under `@e9li/ux-toolkit`. Check that registration if
the controls render without responding to input.

## Icons

Icons use the `e9li` UX Icons set, registered by the bundle:

```twig
<twig:e9li:Icon name="check" />
```

## Optional bundle configuration

```yaml
# config/packages/e9li_ux_toolkit.yaml
e9li_ux_toolkit:
    # Apply the e9li form theme to every form. Default: false.
    # Leave off when the app has its own theme and opt in per template.
    form_theme: true

    # Default control size for fields rendered by the form theme: sm, md, lg.
    # Override per field with the "e9li_size" option. Default: md.
    default_size: md

    # Locale for the datepicker/timepicker controls.
    # Default: null (the request locale is used).
    locale: null
```

## Install a recipe

The repository also contains one recipe per top-level component. To copy a
template from the installed private package, for example the button:

```shell
mkdir -p templates/components
cp -i vendor/e9li/ux-toolkit/button/templates/components/Button.html.twig templates/components/
```

This copies `templates/components/Button.html.twig` into your app. That
copy still calls `<twig:e9li:*>` and the PHP class helpers, so the Composer
package stays required. Stimulus controllers, icons, and CSS are not copied.
Copied files are not upgraded when the package changes.
