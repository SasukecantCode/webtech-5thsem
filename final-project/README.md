# Chanaya Times — CodeIgniter 4 version

Same site as `../News_project`, rebuilt on CodeIgniter 4 (MVC). It uses the **same `chanaya_times` database**, so articles you add in one version show up in the other.

## Run it

1. Enable PHP's `intl` extension once (CodeIgniter needs it):
   `sudo sed -i 's/^;extension=intl/extension=intl/' /etc/php/php.ini`
2. From `/home/claude/webtech_bs`: `make up`, then `make ci-serve`
3. Open **http://localhost:8080/**

Database credentials live in `News_ci/.env`. That file is private and Git ignores it. It was filled in from `News_project/server/config.local.php`.

## Old file → new file

| Old (News_project) | New (News_ci) |
| --- | --- |
| one `.php` file per page | `app/Config/Routes.php` maps each URL to `Controller::method` |
| `index.php`, `categories.php`, `search.php`, `article.php` | `app/Controllers/News.php` + `app/Views/news/*` |
| `login.php`, `signup.php` | `app/Controllers/Auth.php` + `app/Views/auth/*` |
| `admin.php`, `article_form.php`, `delete.php` | `app/Controllers/Admin.php` + `app/Views/admin/*` |
| SQL written in each page | `app/Models/ArticleModel.php`, `app/Models/UserModel.php` |
| `includes/header.php` + `footer.php` | `app/Views/layouts/main.php` |
| `includes/article_cards.php` | `app/Views/partials/article_cards.php` |
| `includes/db.php` (`e()`, CSRF helpers) | built in: `esc()`, `csrf_field()`, and the global `csrf` filter in `app/Config/Filters.php` |
| `server/config.local.php` | `.env` |
| `styles.css` | `public/css/styles.css` |

## URLs

`/` · `/categories?category=AI` · `/search?q=word` · `/article/4` · `/login` · `/signup` · `/logout` · `/admin` · `/admin/new` · `/admin/edit/4` · `POST /admin/delete/4`

Article management still has no login check, same as the original. Before going public, add an auth filter to the `admin` routes.

## Why `php spark serve` instead of Apache

Apache here has `mod_rewrite` off and `AllowOverride None`. That means CodeIgniter's `.htaccess` files are ignored. If you copied the project into `/srv/http`, anyone could download `.env` (your DB password) and `writable/`. To use Apache, point a VirtualHost `DocumentRoot` at `News_ci/public` only.
