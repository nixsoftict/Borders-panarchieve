# Pan-Africa Archives on Borders Literature Online

Adds a **Pan-Africa Archives** menu with a page per author (**Olatoun Gabi-Williams**, **Lola Bailey**, **Dami Williams-Shires**), listing each author's pan-African articles (newest first), and an article page.

## What changed

| File | What it does |
|---|---|
| `database/pan_african_archive.sql` | Creates table `pan_african_archive` and loads all 49 articles (Olatoun 25, Lola 19, Dami 5). Re-running it replaces the table. |
| `database/pan_african_archive_add_dami.sql` | Adds only Dami's 5 articles to an existing table (other authors untouched). |
| `borders-site/pan_africa_olatoun.php` | Olatoun's list page (copy of `features.php`, filtered by `author_slug = 'olatoun'`). |
| `borders-site/pan_africa_lola.php` | Lola's list page (same, `author_slug = 'lola'`). |
| `borders-site/pan_africa_dami.php` | Dami's list page (same, `author_slug = 'dami'`). |
| `borders-site/pan_africa_details.php` | One article, `?q=<url>` (copy of `features_details.php`, without the comments form). |
| 63 existing pages | Menu: new **Pan-Africa Archives** dropdown after **Articles**. |
| `borders-site/Scripting/first.css` | Menu sits in the page flow so it no longer covers page titles. |
| `borders-site/fix_encoding.php` | One-time repair of garbled characters (already run; delete from the server). |
| `uploads/pan_african_archive/<author>/<article>/` | Article images (in the upload zip, built from `*-articles/*/images`). |

## Table `pan_african_archive`

`id`, `author` (full name), `author_slug` (`olatoun` / `lola` / `dami`), `title`, `url` (unique slug), `describ` (summary), `details` (article HTML), `img` (featured image, relative to `uploads/`), `categories`, `source_url` (original pan-African link), `date`.

Text is stored with special characters as HTML entities (`&#8217;`), so it shows correctly whatever character set the database connection uses. The new pages read through the site's existing `$PDO` connection with prepared statements.

To add another author later: insert rows with a new `author_slug`, copy `pan_africa_lola.php` and change the two lines at the top (`$archive_author_slug`, `$archive_author_name`), add a menu line to every page, and add the slug to `$authorPages` in `pan_africa_details.php`.

## Installing (cPanel)

1. **Back up** first: File Manager → select `public_html` files → Compress, and phpMyAdmin → Export.
2. **Database:** phpMyAdmin → `borderslite_db` → Import → `pan_african_archive.sql` → Go.
3. **Files:** File Manager → `public_html` → Upload `upload-to-public_html.zip` → right-click → Extract (overwrite the 63 pages when asked).
4. Open https://bordersliteratureonline.net/pan_africa_olatoun.php and https://bordersliteratureonline.net/pan_africa_lola.php.
