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

Current version: **0.4.8**. The version number is the `$version` value in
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
2. Make these folders writable by PHP: `_config`, `_media`, `_favicon`, `_templates`,
   `_scripts/smarty`.
3. Open the site in the browser. Every address leads to the setup wizard (`/_setup/`) until it is done:
   1. **Database.** Host, user, password and database name. The wizard can create the database. It
      writes these values to `_config/z.php`, which it creates from `_config/z.sample.php`.
   2. **Site.** Site name, the administrator (name, surname, e-mail, password) and, optionally, a code
      editor password. The wizard then:
      - creates every table, with all admin pages (Pages, Categories, Products, Design with Site Icon,
        Templates and Holders, Media, Users, Preferences, E-commerce, Builds, Database, Run Queries),
        the member pages (`/signup`, `/login`, `/account`…), the default holders and template,
        English and Turkish, the Administrator / Editor / Member ranks, five currencies and two payment methods;
      - creates the administrator and the `z` row (site settings), and `_config/editor.php` if a code
        editor password was given;
      - creates the runtime folders (`_media/cache`, `_media/hidden_drive`, `_templates/cache`…);
      - sets `SETUP` to `true`. From then on `/_setup/` answers 404.
4. Log in at `/_admin/` with your name, surname and password.

If tables of ultimate Z already exist in the database, the wizard lists them and installs only after you
confirm that they will be deleted.

The tables and default rows are in `_setup/schema.php`. When you add an admin page, add it there too.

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
| `_setup/` | the setup wizard (`index.php`) and the database of a new installation (`schema.php`) |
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
| simple-datatables | 7.2.0 | admin list tables (`.zTable`) |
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

## Local development (Docker)

```
docker compose up -d
```

Opens the site at http://localhost:8080 with PHP 8.2 + Apache and MariaDB 10.11. In the setup wizard use
host `db`, user `uz`, password `uz`, database `ultimate_z`. Apache listens on 8080 inside the container, so
`.htaccess` does not send local requests to https. `docker/local-host.php` keeps the port in the links.

## UI: one place for sizes

Buttons, inputs, labels and text sizes read the variables at the top of `_scripts/ultimate-z/z.css`
(`--zFont*`, `--zSpace*`, `--zButton*`, `--zControl*`). Use the components instead of utility classes:

| | |
|---|---|
| Button | `<a class="zButton primary">`; look: `primary`, `secondary`, `danger`, `ghost`; size: `small`, `large`; `block` for full width |
| Input group | `<div class="zGroup"><label class="zAddon" for="x">Name</label><input class="zInput" id="x"></div>` |
| Message | `<div class="zAlert">…</div>`, `<div class="zAlert success">…</div>` |
| Text size | `zFont-xs`, `zFont-sm`, `zFont-md`, `zFont-lg`, `zFont-xl`, `zFont-2xl` |

## CSS build (zStyle)

`_classes/zStyle.php` writes the CSS of the site ahead of time, like Tailwind: it reads the templates, holders,
starters, builds and the page content, writes the utility classes they use (`pad-10`, `font-16`, `rad-20` …,
same rules as `z.js`) and keeps only the used rules of `z.css`. One file for the admin panel, one for the site:
`_scripts/ultimate-z/build/z.admin.css` and `z.front.css`. `z.js` then only creates styles for classes
that are not in the build (for example HTML typed into a page after the last build).

It runs by itself when a build file is missing or `z.css` changed, after a save in the code editor or on a
page, and with **Preferences → Clear caches**. From the command line: `php _scripts/ultimate-z/build.php`.
The `build` folder is generated: it is not in git.

After changing `z.css`, also update `z.min.css` (used by the setup page, the code editor, and the site
while there is no build).

## E-mail

Every e-mail (password renewal, payment links) is sent by `_classes/zMailer.php` with the site's own
settings: **Preferences → E-mail** (SMTP server, port, security, user, password, sender). They are saved in
`_config/mail.php`, which is in `.gitignore` because it holds the SMTP password. Without an SMTP server the
hosting's `mail()` is used. **Send a test e-mail to me** checks the settings.

Locally, `docker compose up -d` also starts Mailpit: use SMTP server `mailpit`, port `1025`, security
`None`, and read the e-mails at http://localhost:8025.

## Updates

**Preferences → Software Update** updates the site from the releases of this repository on GitHub
(`_classes/zUpdate.php`):

1. it asks GitHub for the latest release; nothing about the site is sent,
2. it downloads `ultimate-z-<version>.zip` and checks its Ed25519 signature (`.sig`) against
   `zUpdate::PUBLIC_KEY`; an unsigned or changed package is never installed,
3. it copies the core files. The theme (`_templates/<id>`, `_holders/<id>`), uploads, add-ons,
   `_config/z.php`, `_config/mail.php`, `.htaccess` and `web.config` are never touched,
4. replaced and deleted files are kept in `_config/update/backup-<old version>-<time>/`; if a step fails,
   they are put back,
5. it deletes the files listed in `_setup/obsolete.txt` and runs `_setup/migrations/<version>.php` for
   every version between the old and the new one (see `_setup/migrations/README.md`),
6. it rebuilds the CSS and clears the caches.

### Making a release

1. Change `$version` in `_starters/back/preferences/_starter.php`, add `_setup/migrations/<version>.php`
   if the database changes, and list removed files in `_setup/obsolete.txt`.
2. Merge into `dev`, then tag and push: `git tag v0.4.6 && git push origin v0.4.6`.
3. `.github/workflows/release.yml` checks that the tag matches `$version`, packs the repository with
   `git archive` (without `docker/` and `.github/`, see `.gitattributes`), signs the zip and publishes the
   release.

The workflow needs the repository secret `ULTIMATE_Z_SIGNING_KEY`: the base64 Ed25519 private key that
belongs to `zUpdate::PUBLIC_KEY`. Keep the key out of the repository. If it is lost, make a new key pair,
put the new public key in `zUpdate::PUBLIC_KEY` and release that version by hand once.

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

- **Login.** Administrators (rank 1) who are logged in to the admin panel open the editor directly.
- **Password.** The editor also has its own password, for when the site is broken and the panel does not open:
  - The setup wizard can set it.
  - Otherwise, the editor page offers a form that creates a password hash. It can also generate a random password.
    Copy `_config/editor.sample.php` to `_config/editor.php` and put the hash in it, using FTP or the hosting file manager.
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
- The setup wizard only works while `SETUP` is `false`.
- Admin passwords are stored as MD5 hashes (as the login expects). Use long passwords.

## License

[Open Software License 3.0](https://opensource.org/licenses/OSL-3.0)


## Applications (0.4.8)

Admin tools are registered by `_apps/<id>/app.json`. Each manifest declares `id`, translated
`name`, Font Awesome `icon`, `version`, permitted `ranks`, menu `order`, `entry` URL, owned
page IDs (`pages`), optional child links (`children`), and whether the app is `required`.
`requires_ecommerce` keeps commerce tools hidden and inaccessible until e-commerce is enabled.
The existing controllers, templates and URLs remain in place to preserve installed sites and builds.

Administrators can enable or disable bundled applications at **App Store** (`/_admin/apps/`).
Activation is stored in `zApps`; disabling an app preserves its data. Dashboard, Preferences and
App Store cannot be disabled. Both the sidebar and route guards use the same registry. Media
and favicon write endpoints also enforce activation. The standalone code editor respects its
activation while retaining its rescue login if the site database cannot be reached.

Run `_setup/migrations/0.4.8.php` through the updater when upgrading existing sites. New
installations get the same app table and App Store page from `_setup/schema.php`.
The migration preserves activation choices if run again.

Smarty **5.9.1** is bundled in `_scripts/smarty`. `zSmarty::create()` registers the four custom
Z tags and the PHP callbacks supported by the shipped templates. Custom themes using additional
PHP functions must register them there. Compile and output caches use separate `smarty5`
subdirectories; rendered output caching is disabled to keep user data and form tokens private.
PHP's `mbstring` extension must be available when using the bundled non-Composer loader.

Local checks (with Docker running):

```sh
docker compose exec -T web php tests/templates.php
docker compose exec -T web php tests/apps.php
```


Admin applications with child pages use an icon rail and a separate text navigation panel.
Panels and content spacing animate together during navigation. Preferences are split into site,
regional formats, membership, commerce, email, and system/update pages under `/_admin/preferences/`.
The 0.4.8 migration also registers these pages, and can be rerun without resetting activation choices.
The initial loader covers the entire viewport; subsequent admin transitions fade within the content
area, keeping navigation visible. SPA JavaScript and navigation CSS URLs use content hashes.
