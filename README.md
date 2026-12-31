# ByTIC Demo

A blog with an admin area, built with the bytic packages. It is the bytic version of
[symfony/demo](https://github.com/symfony/demo): the Symfony kernel, bundles and attribute routes on one side,
the bytic modules, ORM, forms and admin on the other, in one application.

## Requirements

- PHP 8.4 or newer with `pdo_mysql` (tested on 8.4 and 8.5). Symfony UX 3 needs 8.4.
- MySQL or MariaDB. `docker compose up -d` starts one with the right databases and user.
- Composer. Node is only needed to change the scripts and styles.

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
| Frontend module, in Symfony style (`return $this->render(...)`), with Twig pages | `src/Modules/Frontend/` |
| Admin module on bytic/admin-base, in bytic style (`$this->payload()`), with PHP pages that load Twig parts | `src/Modules/Admin/` |
| Symfony UX components, see below | `templates/components/`, `src/Twig/`, `src/Autocomplete/` |
| Symfony controllers with route attributes (JSON API, RSS, health) | `src/Controller/`, `config/routes/` |
| Routes of the modules | `routes/routes.php` |
| Models, relations, filters | `src/Models/`, `database/migrations/` |
| Application class and service providers (bytic/framework) | `config/app.php` |
| Base controllers (bytic/common) | `src/Modules/AbstractController.php`, `src/Modules/Admin/AbstractAdminController.php` |
| Forms (bytic/common, with CSRF tokens) | `src/Forms/` |
| Sign in and permissions (bytic/common and bytic/auth with Symfony voters) | `src/Modules/Frontend/Controllers/SecurityController.php`, `src/Security/` |
| Loading records from the route (`#[MapRecord]`, `{slug:post}`) | `src/Modules/Frontend/Controllers/PostsController.php`, `src/Controller/PostApiController.php` |
| Symfony constraints and `UniqueRecord` in a bytic form | `src/Forms/Users/ProfileForm.php` |
| Events, queue jobs and notifications | `src/Event/`, `src/EventSubscriber/`, `src/Jobs/`, `src/Notifications/`, `config/packages/messenger.yaml` |
| Scheduled tasks | `scheduler.php`, `src/Console/DailyDigestCommand.php` |
| Commands | `src/Console/` |
| Texts | `translations/en/` |

The Symfony commands work in the bytic console too:

```bash
php vendor/bin/bytic debug:router         # all routes, of the modules and of the Symfony controllers
php vendor/bin/bytic cache:clear          # after changing config/packages/
php vendor/bin/bytic debug:container
```

## Queue and scheduled tasks

A new comment puts a job in the queue, which sends an e-mail to the author of the post. By default the job runs at once
(`sync://`), so nothing else has to run. For a real queue, for example with Redis and its PHP extension:

```bash
composer require symfony/redis-messenger
# in .env.local: MESSENGER_TRANSPORT_DSN=redis://127.0.0.1:6379/jobs and MESSENGER_FAILED_DSN=redis://127.0.0.1:6379/failed
php vendor/bin/bytic messenger:consume async
```

`demo:digest` tells the administrators the number of new comments, every day at 07:00 UTC. Keep one worker running for it:

```bash
php vendor/bin/bytic messenger:consume scheduler_bytic
php vendor/bin/bytic debug:scheduler      # what runs when
```

Restart the worker after changing `scheduler.php`.

E-mails are only sent with `MAIL_MAILER=smtp`, see `.env`.

## Tests

```bash
vendor/bin/phpunit
```

They fill the database `bytic_demo_test` and start their own web server.

## Code quality

[bytic/phpqatools](https://github.com/bytic/phpqatools) brings the tools, and bytic/phpqaconfig their shared rules.

```bash
composer bytic:ci        # everything that GitHub checks: composer.json, code style, PHPStan
composer bytic:fix       # corrects the code style
composer bytic:phpstan   # only PHPStan
```

The settings are in `.php-cs-fixer.dist.php` and `phpstan.neon.dist`. `tools/phpstan/bytic.stub` describes types that the
bytic packages do not declare yet.

## Symfony UX

The pages use the components of [Symfony UX](https://ux.symfony.com/) 3, next to the bytic views, models and forms.

| Component | Where |
|---|---|
| Live Component | Blog search while typing (`PostSearch`), Markdown preview of a comment (`CommentForm`) |
| Twig Component | `<twig:Site:...>` for the blog, `<twig:Admin:...>` for the admin |
| Turbo | Changes the pages of the blog without a full reload. The theme of bytic/admin-base brings its own. |
| Chart.js | Comments on the latest posts, on the dashboard: `src/Modules/Admin/Controllers/IndexController.php` |
| Autocomplete | Tags of a post: `src/Autocomplete/TagAutocompleter.php`, used by the bytic form `src/Forms/Posts/DetailsForm.php` |
| Icons | `assets/icons/`, as `<twig:ux:icon name="bi:search" />` |
| Toolkit | `Button`, `Badge`, `Modal` (Bootstrap kit) and the controller that shows a password (common kit) |

The Toolkit copies its components into the project, where you can change them. To add another one:

```bash
php vendor/bin/bytic ux:install tooltip --kit bootstrap
```

Good to know in a bytic application:

- Twig calls the methods of a record only when you write them as methods: `post.getUser().getName()`, not `post.user.name`.
- In a layout, write `view.render('content')`, because `render()` alone is a function of Symfony.
- Live components answer without the bytic middleware, so without a session. See `src/EventSubscriber/LiveComponentRouteSubscriber.php`.

## Assets

The built files are committed. To change them, run `composer install` first, because the Symfony UX packages and the admin
theme come from `vendor/`. Then `npm install && npm run build`. The sources are `assets/site/` and `assets/admin/`.

## Package versions

`composer.json` only lists the packages that bytic/framework and bytic/common do not bring, and the Symfony packages that the
code uses directly. `composer show 'bytic/*'` lists all of them.

All bytic packages are on released versions, except bytic/actions, which has none yet. To move to newer ones:
`composer update 'bytic/*'`, then run the tests.

## Troubleshooting

`vendor/autoload_runtime.php` is missing: Composer ran as root and skipped its plugins.
Run `COMPOSER_ALLOW_SUPERUSER=1 composer install`.
