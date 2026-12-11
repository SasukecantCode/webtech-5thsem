# Chanaya Times

A beginner-friendly Bootstrap and PHP news site. Each screen is a separate PHP page. PHP reads and writes the MariaDB records directly, so there is no JavaScript API layer.

See [WORKFLOW.md](WORKFLOW.md) for a block-by-block guide to the files and what to edit for each kind of change.

## Start the site

From `/home/claude/webtech_bs`, run:

```sh
make up
make setup
make install
```

`make up` calls the existing `~/Repos/Makefile` to start Apache and MariaDB. `make setup` asks for a MariaDB setup account, creates the `chanaya_times` database and tables, inserts example articles if the table is empty, and creates a limited database account for the site. `make install` copies the project to `/srv/http/webtech_bs/News_project`, the folder Apache serves.

Open **http://localhost/webtech_bs/News_project/**. Use **http://localhost/phpmyadmin/** to inspect the `chanaya_times` database and its `articles` and `users` tables. The unrelated root `connect.php` practice file is not used by this project.

Login and Sign up are optional reader-account pages. Article management currently has no login or admin check, as requested for this local version. Add server-side access checks before publishing the site publicly.

If setup was already run, rerun `make setup` to check the database connection and Delete permission. Existing records are not replaced. If setup prints a `GRANT DELETE` command, run it in phpMyAdmin as a MariaDB administrator so the Delete button can work.

## Which file should I edit?

Start with the file in the first column. Update the paired file when the change affects both.

| Change | Start here, then update… |
| --- | --- |
| Home page heading or latest article list | `index.php`; update `includes/article_cards.php` if card content/layout changes. |
| Category page filter or its article query | `categories.php`; update `includes/db.php` if the available category names change. |
| Search fields or which article text is searched | `search.php`; update `database/schema.sql` if the saved fields change. |
| Article detail page fields or display | `article.php`; update `database/schema.sql` if fields change. |
| Login form or reader password check | `login.php`; update `database/schema.sql` if user-account fields change. |
| Sign-up fields or account validation | `signup.php`; update `database/schema.sql` if user-account fields change. |
| Article list, Edit/Delete actions | `admin.php`; update `delete.php` if the deletion behavior changes. |
| Add/edit article fields and saving | `article_form.php`; update `admin.php` if the article list also needs the changed field. |
| Shared links, site title, Bootstrap, header | `includes/header.php`; page-specific active link is set in that page's PHP file. |
| Shared footer | `includes/footer.php`. |
| Safe output, database connection, categories, form token helper | `includes/db.php`; update pages using the changed helper. |
| Article card design on Home, Categories, and Search | `includes/article_cards.php`; update `styles.css` for custom styling. |
| Fonts, blank picture icon, or custom widths | `styles.css`; Bootstrap classes are written in the relevant PHP page/include. |
| Database tables and columns | `database/schema.sql`; update the SQL queries in the PHP pages that use those fields. Existing databases need a matching SQL change in phpMyAdmin. |
| Starter articles | `database/seed.json`; setup only inserts them when the articles table is empty. |
| First-time database setup and permissions | `setup.php`; update `database/schema.sql` if setup needs a different table structure. |
| PDO connection options | `server/database.php`; machine-specific credentials are in generated `server/config.local.php`. |
| Bootstrap version | `includes/header.php`, in the Bootstrap stylesheet link. |
| A wireframe | Matching `mockups/*-wireframe.html`, then export its PNG and update `mockups/README.md` if needed. |
| Beginner file guide | `WORKFLOW.md`; update this README too if setup or the edit map changes. |

After changing site code, run `make install` to update Apache's copy. Run `make check` to check PHP syntax. PHP needs Apache; opening a PHP file through `file://` or VS Code Live Server will not run it. The reader pages use prepared SQL queries and POST forms use a CSRF token.

## How data moves

For example, Home runs `index.php`, which asks MariaDB for articles, then includes `includes/article_cards.php` to display them. The Articles list links to `article_form.php`; saving submits a normal PHP form, which inserts or updates the row. `delete.php` handles the separate Delete form. phpMyAdmin shows the same database records.
