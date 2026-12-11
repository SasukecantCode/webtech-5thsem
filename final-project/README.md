# Chanaya Times — CodeIgniter 4 version

The same technology-news site as [`../newsapp`](../newsapp), rebuilt on **CodeIgniter 4** (MVC). It reads and writes the **same `chanaya_times` MariaDB database**, so an article added in one version shows up in the other.

## Features

- Home, Categories (`?category=`), Search (`?q=`) and single-article pages
- Reader sign-up, login and logout (passwords hashed with `password_hash`)
- Article management: list, add, edit, delete
- Model-level validation for articles and CodeIgniter validation rules for sign-up
- CSRF protection on every POST through the global `csrf` filter
- Output escaped with `esc()`; queries go through CodeIgniter's Query Builder

## Requirements

- PHP **8.2+** with the `intl` and `mysqli` extensions
- Composer
- MariaDB with the `chanaya_times` database already created. The easiest way is to run `make setup` from the repo root (see the newsapp README).

## Setup

1. Enable `intl` once (Arch-style path; adjust for your distro):

   ```sh
   sudo sed -i 's/^;extension=intl/extension=intl/' /etc/php/php.ini
   ```

2. From the **repo root**, install dependencies and create `.env`:

   ```sh
   make ci-install    # composer install + copy env → .env (if missing)
   ```

3. Edit `final-project/.env`: uncomment and fill in the database lines with the values from `newsapp/server/config.local.php`:

   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = chanaya_times
   database.default.username = chanaya_xxxxxxxx
   database.default.password = <password from config.local.php>
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

   `.env` holds your DB password, and Git ignores it. Don't commit it.

4. Start the dev server:

   ```sh
   make ci-serve      # php spark serve
   ```

5. Open http://localhost:8080/ (this matches `baseURL` in `app/Config/App.php`).

`make ci-check` lints every PHP file under `app/`. `composer test` runs PHPUnit, but the tests in `tests/` are still the CodeIgniter starter examples and don't test the news app.

## Routes

Defined in `app/Config/Routes.php`:

| Method | URL | Controller |
| --- | --- | --- |
| GET | `/` | `News::index` |
| GET | `/categories?category=AI` | `News::categories` |
| GET | `/search?q=word` | `News::search` |
| GET | `/article/{id}` | `News::show` |
| GET, POST | `/login` | `Auth::login` |
| GET, POST | `/signup` | `Auth::signup` |
| GET | `/logout` | `Auth::logout` |
| GET | `/admin` | `Admin::index` |
| GET, POST | `/admin/new` | `Admin::form` |
| GET, POST | `/admin/edit/{id}` | `Admin::form` |
| POST | `/admin/delete/{id}` | `Admin::delete` |

## Project structure (the parts written for this project)

```text
final-project/
├── app/
│   ├── Config/Routes.php          URL → Controller::method
│   ├── Config/Filters.php         global CSRF filter enabled
│   ├── Controllers/
│   │   ├── News.php               home, categories, search, show
│   │   ├── Auth.php               login, signup, logout
│   │   └── Admin.php              article list, add/edit form, delete
│   ├── Models/
│   │   ├── ArticleModel.php       articles table, validation rules, getCategories()
│   │   └── UserModel.php          users table
│   └── Views/
│       ├── layouts/main.php       shared header, nav, footer (Bootstrap 5.3)
│       ├── partials/article_cards.php, errors.php
│       ├── news/                  index, categories, search, article
│       ├── auth/                  login, signup
│       └── admin/                 index (table), form (add/edit)
├── public/                        web root: index.php, css/styles.css
├── writable/                      cache, logs, sessions, uploads
├── env                            template for .env
└── composer.json                  codeigniter4/framework ^4.7
```

Everything else (`app/Config/*` apart from Routes and Filters, `system` in `vendor/`, `spark`, `builds`, `preload.php`) is CodeIgniter's standard starter code.

## How it maps to the plain PHP version

| newsapp | final-project |
| --- | --- |
| one `.php` file per page | `Routes.php` maps each URL to a controller method |
| `index.php`, `categories.php`, `search.php`, `article.php` | `Controllers/News.php` + `Views/news/*` |
| `login.php`, `signup.php` | `Controllers/Auth.php` + `Views/auth/*` |
| `admin.php`, `article_form.php`, `delete.php` | `Controllers/Admin.php` + `Views/admin/*` |
| SQL written inside each page | `Models/ArticleModel.php`, `Models/UserModel.php` |
| `includes/header.php` + `footer.php` | `Views/layouts/main.php` |
| `includes/article_cards.php` | `Views/partials/article_cards.php` |
| `e()`, `csrf_field()`, `check_csrf()` in `includes/db.php` | built-in `esc()`, `csrf_field()` and the `csrf` filter |
| `server/config.local.php` | `.env` |
| `styles.css` | `public/css/styles.css` |

## Why `php spark serve` and not Apache

The local Apache has `mod_rewrite` off and `AllowOverride None`, so CodeIgniter's `.htaccess` files are ignored. If you copied this folder into `/srv/http`, anyone could download `.env` (with the DB password) and `writable/`. To use Apache, make a VirtualHost whose `DocumentRoot` is **only** `final-project/public`.

## Known limitations

- **`/admin` has no access control.** It's the same as the original: anyone can add, edit or delete articles. Add an auth filter (e.g. check `session('user_id')`) to the `admin/*` routes before going public.
- Logout is a GET link. A POST would be safer against cross-site logout.
- Unlike `newsapp/delete.php`, `Admin::delete` doesn't show a friendly message if the database account lacks DELETE permission.
- The PHPUnit tests are the framework's examples, not tests of this app.
