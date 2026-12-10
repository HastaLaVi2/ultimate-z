# ultimate Z

ultimate Z is an all-in-one PHP web package. It is a small CMS that includes:

- an admin panel;
- multi-language pages and categories;
- a page builder made of templates and holders;
- media management and users;
- an e-commerce module (products, orders, members, virtual POS payments);
- developer tools.

The front end and the back end share the same template language (Smarty) and the same CSS/JS toolkit
(`z.css` / `z.js`).

Current version: **0.4.5**. The version number is the `$version` value in
`_starters/back/preferences/_starter.php`.

## Requirements

| | |
|---|---|
| PHP | **7.3 or newer**, tested on **8.0**. Use 8.0–8.2: the bundled Smarty 4.3 does not officially support PHP 8.3+. |
| Database | MySQL 5.7+ or MariaDB 10.3+ (InnoDB, `utf8mb4`) |
| Web server | Apache or LiteSpeed with `mod_rewrite` and `.htaccess` support (for IIS, `web.config` is included) |
| HTTPS | required: `.htaccess` redirects http → https and www → the bare domain |

PHP extensions:

| Extension | Used for |
|---|---|
| `mysqli` | database (required) |
| `mbstring`, `iconv`, `json` | text handling (required) |
| `session` | admin login (required) |
| `gd` with WebP | converting image uploads to WebP (`imagick` is used if GD has no WebP) |
| `exif`, `fileinfo` | detecting the image type on upload |
| `curl` | favicon generation, updates, virtual POS |
| `zip` | unpacking the favicon package |
| `openssl` | virtual POS (bank) requests |

## Installation

1. Copy the files to the web root.
2. Copy `_config/z.sample.php` to `_config/z.php`. Leave `SETUP` as `false`.
3. Open the site in the browser. The setup wizard asks for the database details and writes them to
   `_config/z.php`. It can create the database for you. It then creates the tables and the first admin
   user, and sets `SETUP` to `true`.
4. Make these folders writable by PHP: `_config`, `_media/uploads`, `_media/user`, `_favicon`,
   `_templates/cache`, `_scripts/smarty/cache`.

`_config/z.php` holds passwords. It is in `.gitignore`: never commit it.

## Folder layout

| Path | Content |
|---|---|
| `__start.php` | the router: language, URL → page, login, starters, Smarty |
| `_admin/` | admin panel pages (Smarty templates); each folder is a page |
| `_starters/back/`, `_starters/front/` | the PHP for a page: `_starter.php` runs before its template and answers its form and AJAX posts |
| `_classes/` | core classes (`zPage`, `zHolder`, `zContent`, `zTools`, `zUser`…), auto-loaded |
| `_templates/` | front-end themes: `_templates/<id>/_template.tpl`; `_main.tpl` is the layout they share |
| `_holders/` | content blocks used inside templates: `_holders/<id>/_holder.tpl`, plus `head.tpl`, `footer.tpl` and `favicon.tpl` |
| `_config/` | `z.php` (site settings), `zDB.php`, the admin language files `_en.php` / `_tr.php` |
| `_media/` | uploaded images and videos; `upload.php` / `delete.php` are for admins only |
| `_favicon/` | generated site icons |
| `_builds/` | optional add-ons ("builds") |
| `_scripts/` | bundled libraries (below) and `ultimate-z/` (`z.css`, `z.js`) |

## Bundled packages

PHP:

| Package | Version | Used for |
|---|---|---|
| [Smarty](https://www.smarty.net/) | 4.3.0 | templates |
| [PHPMailer](https://github.com/PHPMailer/PHPMailer) | 6.5.1 | e-mail (forgotten password, orders) |
| [mews/pos](https://github.com/mewebstudio/pos) | 0.13.0 | virtual POS for Turkish banks (`_scripts/virtual-pos`, with its Symfony and PSR dependencies) |

JavaScript / CSS:

| Package | Version | Used for |
|---|---|---|
| jQuery | 3.6.4 | admin and front-end scripts |
| simple-datatables | 5.15.1 | admin list tables (`.zTable`) |
| Summernote | 0.8.18 | rich text editor |
| FilePond | 4.28.2 | file uploads |
| ApexCharts | 3.23.1 | dashboard charts |
| Font Awesome Free | 6.2.1 | icons |
| Owl Carousel | 2.3.4 | sliders |
| Toastify | 1.9.3 | notifications |
| lazysizes | 5.3.2 | lazy loading images |
| IMask | 6.6.3 | input masks |
| Dragula | 3.7.3 | drag-and-drop ordering |
| html2canvas | 1.3.2 | screenshots |
| vanillajs-datepicker | 1.3.1 | date fields |
| Calentim | 2.17.1 | date ranges |
| imagetracer, credit_card, validation.js | | image tracing, the card form, form validation |

The code editor loads CodeMirror 5 from cdnjs. Without internet access it falls back to a plain text area.

## Admin panel

- **Pages / Categories / Products**: multi-language content, built from a template and holders.
- **Design**:
  - **Site icon**: generated through realfavicongenerator.net. It needs `FAVICON_API_KEY` in `_config/z.php`.
  - **Templates** and **Holders**: each one has an **Edit Code** button that opens the code editor.
- **Media**, **Users**, **Preferences**, **E-commerce** (orders, members, statuses, payment methods, features).
- **Develop**:
  - **Builds**: add-ons.
  - **Advanced → Database**: every table with its row count and size; view, search, sort, add, edit and delete rows.
  - **Advanced → Run Queries**: runs SQL. Separate several statements with `;`. Past queries are kept in a history.
  - **Code Editor** (`/_admin/code/`): see below.

## Code editor

`/_admin/code/` edits any file of the site in the browser. It does not use the database, Smarty or any
class of ultimate Z, so it still opens after a change has broken the site.

- **Password.** The editor has its own password and stays closed until it is set:
  - On the first visit, the page offers a form that creates a password hash. It can also generate a random password.
  - Copy `_config/editor.sample.php` to `_config/editor.php` and put the hash in it, using FTP or the hosting file manager.
- **Lockout.** Five wrong passwords lock the IP address for 15 minutes. A session ends after 30 minutes without use.
- **Versions.** Every save and delete keeps the previous version: the last 20 per file, in
  `_config/editor-backups/`. Old versions can be loaded from the **Versions** menu.
- **Syntax check.** PHP files are syntax-checked before they are saved.
- **Factory originals.** On the first login with a new version, the core files are copied once to
  `_config/editor-factory/<version>/`. These copies are never changed.
  - The core is everything except the theme (`_templates`, `_holders`, `_favicon`), uploads, caches and `_config/z.php`.
  - The **Factory** button lists the core files that differ from their originals and restores the selected ones.
  - The **Versions** menu also offers a single file's factory original.

## Security notes

- Keep `_config/z.php` and `_config/editor.php` out of version control. Both are in `.gitignore`.
- The stand-alone scripts in `_media/` and `_favicon/` check the admin session through `_classes/zGate.php`.
  New stand-alone scripts should do the same.
- Admin starters send users without the right rank to the 403 page and stop there.

## Known issues

- The setup wizard (`_starters/setup/3/tables.php`) creates admin pages 1–18 only. The later pages
  (19–34: Builds, Holders and the e-commerce pages, among others) have to be added to `zPages` /
  `zPages_tr` by hand on a new installation. The Templates page (35) adds itself the first time
  **Design** is opened.

## License

[Open Software License 3.0](https://opensource.org/licenses/OSL-3.0)
