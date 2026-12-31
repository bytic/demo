# ByTIC Demo

A blog with an admin area, built with the bytic packages. It is the bytic version of
[symfony/demo](https://github.com/symfony/demo): the Symfony kernel, bundles and attribute routes on one side,
the bytic modules, ORM, forms and admin on the other, in one application.

## Requirements

- PHP 8.2 or newer with `pdo_mysql` (tested on 8.3)
- MySQL or MariaDB. `docker compose up -d` starts one with the right databases and user.
- Composer. Node is only needed to change the look of the admin.

## Install

```bash
composer install
docker compose up -d                      # or create the database yourself and put it in .env.local
php vendor/bin/bytic migrations:migrate
php vendor/bin/bytic demo:seed            # deletes all content and loads the demo content
php -S 127.0.0.1:8000 -t public public/router.php
```

Open <http://127.0.0.1:8000>. Every demo account has the password `kitten`:

| Account | Can do |
|---|---|
| `jane@example.com` | Administrator: the admin area, and editing their own posts |
| `tom@example.com` | Administrator, with other posts |
| `john@example.com` | User: comments and a profile |

`demo:users` lists them. Settings are in `.env`; put your own in `.env.local`.

## Where to look

| Topic | Files |
|---|---|
| Front controller, kernel, bundles | `public/index.php`, `bootstrap/app.php`, `config/bundles.php`, `config/packages/` |
| Frontend module, in Symfony style (`return $this->render(...)`) | `src/Modules/Frontend/` |
| Admin module on bytic/admin-base, in bytic style (`$this->payload()`) | `src/Modules/Admin/` |
| Symfony controllers with route attributes (JSON API, RSS, health) | `src/Controller/`, `config/routes/` |
| Routes of the modules | `routes/routes.php` |
| Models, relations, filters | `src/Models/`, `database/migrations/` |
| Application class and service providers (bytic/framework) | `config/app.php` |
| Base controllers (bytic/common) | `src/Modules/AbstractController.php`, `src/Modules/Admin/AbstractAdminController.php` |
| Forms (bytic/common, with CSRF tokens) | `src/Forms/` |
| Sign in and permissions (bytic/common and bytic/auth with Symfony voters) | `src/Modules/Frontend/Controllers/SecurityController.php`, `src/Security/` |
| Events and mail | `src/Event/`, `src/EventSubscriber/` |
| Commands | `src/Console/` |
| Texts | `translations/en/` |

The Symfony commands work in the bytic console too:

```bash
php vendor/bin/bytic debug:router         # all routes, of the modules and of the Symfony controllers
php vendor/bin/bytic cache:clear          # after changing config/packages/
php vendor/bin/bytic debug:container
```

## Tests

```bash
vendor/bin/phpunit
```

They fill the database `bytic_demo_test` and start their own web server.

## Admin assets

The built files are committed. To change them: `npm install && npm run build` (sources: `assets/`).

## Package versions

All bytic packages are on released versions, except bytic/actions, which has none yet. To move to newer ones:
`composer update 'bytic/*'`, then run the tests.

## Troubleshooting

`vendor/autoload_runtime.php` is missing: Composer ran as root and skipped its plugins.
Run `COMPOSER_ALLOW_SUPERUSER=1 composer install`.
