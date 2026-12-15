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

Development version: **0.4.9** (latest published release: **0.4.8** until the next release). The version number is the `$version` value in
`_starters/back/preferences/_starter.php`.

## Requirements

| | |
|---|---|
| PHP | **8.2 or newer**; local checks run on PHP 8.2 with Smarty 5.9.1. |
| Database | MySQL 5.7+ or MariaDB 10.3+ (InnoDB, `utf8mb4`) |
| Web server | Apache or LiteSpeed with `mod_rewrite` and `.htaccess` support (for IIS, `web.config` is included; for nginx, see [nginx and Plesk](#nginx-and-plesk)) |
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
| `zip` | application ZIP installation, release updates and favicon packages |
| `sodium` | checking the Ed25519 signatures of release packages |
| `openssl` | virtual POS (bank) requests |

## Installation

1. Copy the files to the web root.
2. Make these folders writable by PHP: `_config`, `_media`, `_favicon`, `_templates`,
   `_scripts/smarty`, and `_apps` (needed to install application packages).
3. Open the site in the browser. Every address leads to the setup wizard (`/_setup/`) until it is done:
   1. **Database.** Host, user, password and database name. The wizard can create the database. It
      writes these values to `_config/z.php`, which it creates from `_config/z.sample.php`.
   2. **Site.** Site name, the administrator (name, surname, e-mail, password) and, optionally, a code
      editor password. The wizard then:
      - creates every table, with all admin pages (Pages, Categories, Products, Design with Site Icon,
        Templates and Holders, Media, Users, Preferences, E-commerce, App Store, Database, Run Queries),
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
| `_admin/` | shared admin layout/navigation and compatibility entry URLs; app-owned templates live under `_apps` |
| `_apps/<id>/` | one self-contained application: `app.json`, `admin/`, `starters/`, `classes/`, `assets/` |
| `_starters/front/` | shared front-end page handlers |
| `_starters/back/preferences/_starter.php` | version metadata retained for updater compatibility |
| `_classes/` | core classes (`zPage`, `zHolder`, `zContent`, `zTools`, `zUser`…), auto-loaded |
| `_templates/` | front-end themes: `_templates/<id>/_template.tpl`; `_main.tpl` is the layout they share |
| `_holders/` | content blocks used inside templates: `_holders/<id>/_holder.tpl`, plus `head.tpl`, `footer.tpl` and `favicon.tpl` |
| `_setup/` | the setup wizard (`index.php`) and the database of a new installation (`schema.php`) |
| `_config/` | `z.php` (site settings), `zDB.php`, the admin language files `_en.php` / `_tr.php` |
| `_media/` | uploaded images and videos; `upload.php` / `delete.php` are for admins only |
| `_favicon/` | generated site icons |
| `_builds/` | legacy import location; 0.4.9 moves installed builds to individual application folders |
| `_scripts/` | bundled libraries (below) and `ultimate-z/` (`z.css`, `z.js`) |

## Bundled packages

PHP:

| Package | Version | Used for |
|---|---|---|
| [Smarty](https://www.smarty.net/) | 5.9.1 | templates |
| [PHPMailer](https://github.com/PHPMailer/PHPMailer) | 6.5.1 | e-mail (forgotten password, orders) |
| [mews/pos](https://github.com/mewebstudio/pos) | 0.13.0 | virtual POS for Turkish banks (`_scripts/tr_virtual-pos`, with its Symfony and PSR dependencies) |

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
application folders, shared starters and the page content, writes the utility classes they use (`pad-10`, `font-16`, `rad-20` …,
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
2. Merge into `dev`, then tag and push: `git tag v0.4.9 && git push origin v0.4.9`.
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
- **App Store**: install application/library ZIP packages and manage their activation.
- **Developer tools**:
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

## Site customizations

Updates replace the core files, so a site must not edit them. Code that belongs to one site goes in
`_config/site.php` (the updater never touches it; it is loaded on every request when it exists):

```php
<?php
// the category whose pages are the main menu (the default is 1)
define("SITE_MAIN_MENU_CATEGORY", 12);

// a helper for the theme: {$zPageStarter->getSpecial($id, $lang)} calls zSite_getSpecial($starter, $id, $lang)
function zSite_getSpecial($starter, $id_category = null, $id_lang = null) {
    return array(array(), array());
}
```

Themes live in `_templates/<id>` and `_holders/<id>`, which are also kept across updates.

## nginx and Plesk

nginx does not read `.htaccess`. This is the case on a Plesk site that runs "nginx only", and on any
server where `AllowOverride` is off. There the routing and the protection of `_apps/` have to be set
in the server's own configuration. In Plesk: **Domains → your domain → Apache & nginx Settings →
Additional nginx directives**. Put these rules in (the order matters: the first match wins):

```nginx
# every address that is not a file goes to the router
location / { try_files $uri $uri/ /index.php?$args; }

# robots.txt and sitemap.xml are made by PHP
location = /robots.txt  { rewrite ^ /robots.php last; }
location = /sitemap.xml { rewrite ^ /sitemap.php last; }

# applications are private: only the static files in their assets/ folder are served
location ~* ^/_apps/[a-z][a-z0-9-]*/assets/.*\.(css|js|map|json|woff2?|ttf|otf|eot|png|jpe?g|gif|webp|ico)$ { try_files $uri =404; }
location ~* ^/_apps/ { return 403; }

# the old .htaccess denied these as well
location ~* \.(pl|txt|tpl|inc)$ { return 403; }
```

The http → https and www → bare domain redirects of `.htaccess` are done in Plesk itself
(*Hosting settings → Permanent SEO-safe 301 redirect*, and *SSL/TLS settings → Permanently redirect
from HTTP to HTTPS*).

Check it from a browser or `curl -I`:

| Address | Must answer |
|---|---|
| `/_apps/dashboard/app.json` | 403 |
| `/_apps/dashboard/classes/zDashboardStats.php` | 403 |
| a CSS or JS file under `/_apps/jquery/assets/` | 200 |
| `/robots.txt` | 200 |

The admin dashboard also checks this whenever it opens: if `app.json` of an application can be
opened from the web, it shows a warning at the top.

## License

[Open Software License 3.0](https://opensource.org/licenses/OSL-3.0)


## Application packages (0.4.9)

Each application owns its files in **`_apps/<id>/`**. The old **Builds / Geliştirmeler** application
has been removed. Extensions are independent App Store entries, and CSS/JavaScript libraries can
be installed as library applications without adding a sidebar item.

Bundled tools keep their existing URLs. For example, `/_admin/users/` renders
`_apps/users/admin/_template.tpl` and runs `_apps/users/starters/_starter.php`. The admin shell,
shared services, template engine and common runtime libraries remain shared core infrastructure.
Application-specific classes, including developer database helpers and the standalone code editor,
are stored in their owning application folders.

```text
_apps/my-tool/
  app.json                  # identity, type, pages, permissions and assets
  admin/_template.tpl       # Smarty page, extending _main.tpl
  starters/_starter.php     # page controller, class zPageStarter extends zPage
  classes/                  # optional private classes loaded by the controller
  assets/                   # public CSS, JS, fonts and images
```

### Install and activate

1. Open **App Store** (`/_admin/apps/`) as an administrator.
2. Choose a ZIP with `app.json` at its root, or one top-level application folder containing it.
3. Click **Install Application / Uygulama Yükle**. New applications are installed **disabled**;
   installation does not execute their PHP files.
4. Enable any required library applications, then enable the application. Libraries load their declared
   assets automatically; admin tools appear in the sidebar according to their permissions.

The catalog also lists the bundled JS/CSS and PHP runtime packages, with an **Applications / Libraries** filter. These shared system dependencies are labeled **Core library**; user-installed library apps keep their enable/disable controls.

Only administrators can install or change activation. Required core tools cannot be disabled.
An existing application ID or occupied URL is rejected rather than overwritten. Installing packages
is limited to 32 MiB compressed, 128 MiB expanded and 4,000 entries; PHP's `upload_max_filesize` and
`post_max_size` may impose lower limits. The `_apps` directory must be writable by PHP. Its access
rule (`.htaccess`, or IIS URL Authorization through `web.config`) must remain in place: application PHP files and templates are private, served through the router.

Packages are checked for invalid paths, traversal, symbolic links, duplicate entries and server
configuration files. Library packages cannot contain PHP or HTML files. Application PHP runs only
when an enabled application is requested. Use packages from sources you trust.

### A management application

```json
{
  "id": "my-tool",
  "name": "My Tool",
  "version": "1.0.0",
  "type": "application",
  "icon": "fas fa-puzzle-piece",
  "entry": "/_admin/apps/my-tool",
  "ranks": [1, 2],
  "scope": "admin",
  "routes": [
    {
      "url": "/_admin/apps/my-tool",
      "name": "My Tool",
      "template": "admin/_template.tpl",
      "starter": "starters/_starter.php"
    }
  ],
  "assets": { "css": ["assets/app.css"], "js": ["assets/app.js"] }
}
```

Uploaded application URLs must stay under `/_admin/apps/<id>`. Each route uses a `_template.tpl`
file and an optional PHP starter. The installer assigns site-local page IDs and stores their bindings
in the installed manifest. IDs are reassigned when a package is installed on another site.
A starter uses the existing `zPageStarter::_zStarter($data, $zSmarty)` interface; load private classes
with paths relative to that starter. Core services are available through the shared autoloader.

### A CSS/JavaScript library

```json
{
  "id": "my-library",
  "name": "My Library",
  "version": "1.0.0",
  "type": "library",
  "scope": "both",
  "assets": {
    "css": ["assets/library.css"],
    "js": ["assets/library.js"]
  }
}
```

`scope` is `admin`, `front`, or `both`. CSS/JS paths must be inside `assets/`. Libraries have no routes,
page IDs or sidebar links. Add `"dependencies": ["my-library"]` to an application to load a library
before its own assets. Required dependencies must be installed and enabled; a dependency cannot be
disabled while an enabled application uses it.

Public files are delivered through `_scripts/app-assets.php/<id>/assets/<file>`, with the correct
content type and an activation check. Path-based asset URLs preserve CSS relative font/image URLs.
The gateway never serves application PHP or template files. CSS and JavaScript URLs use content hashes.
Enabling/disabling a library takes effect on a full page reload.

Working examples are in [`examples/apps/sample-accent`](examples/apps/sample-accent) (library) and
[`examples/apps/sample-notes`](examples/apps/sample-notes) (management page). Install and enable the
accent library first, then the notes application. To make ZIP files from these folders:

```sh
cd examples/apps
zip -r sample-accent.zip sample-accent
zip -r sample-notes.zip sample-notes
```

### Migration and updates

The 0.4.9 updater moves core application files to their app folders and retires the grouped Builds
screen. Installed legacy `_builds/*/_build.php` extensions are moved into individual `_apps/legacy-*`
folders, registered independently, and retain their active state. Their compatibility adapter still
supports the `zBuild` hooks. Extensions with hard-coded `_builds` file/asset references should update
those references to their new application paths and the public asset gateway.

New sites get the App Store table and page registrations from `_setup/schema.php`. Existing sites
run migrations in version order. Repeated migrations preserve application activation choices.
New tools ship as disabled packages; custom installed app folders are ignored by the core Git checkout and are not part of its release ZIP.

### Templates and admin navigation

Smarty **5.9.1** is bundled. `zSmarty::create()` registers the Z tags and explicitly supported PHP
callbacks; custom themes using extra PHP functions must register them there. Output caching is off,
and compiled files use separate `smarty5` directories.

Applications with child pages use an animated icon rail and separate text navigation panel. The narrow
rail has a Z monogram and square 48×48 icons. Preferences are separate site, regional, membership,
commerce, email and system/update pages. The initial loader covers the viewport; subsequent admin
transitions fade in the space remaining beside the navigation.

### Notifications and translation overrides

**Notifications** is a separate application for administrators and editors. Existing admin Toastify
messages are saved per recipient with their type, creation time, source path and read state. The bell
shows unread counts; the history supports marking individual notifications or all of them as read.
A retry uses the same event identifier to prevent duplicate records. Requests require a session token
and cannot read or change another recipient's notifications.

Use `zNotify('Saved', 'success')` for typed browser messages, or pass `notificationType` to Toastify.
Transient messages can opt out with `notification: false`. Only toast text is captured; form contents,
URL queries and fragments are excluded. Applications can record trusted business events directly with
`(new zNotifications(zDB::get()->conn))->record($recipientId, $message, $level, $sourcePath, $eventId)`.
Order/payment events, low stock, new membership, update results and mail delivery failures can use
this API; these additional event producers are not enabled automatically.

**Translations** is an administrator application. PHP files remain the source of default translations.
Database values override them after language/theme loading, including on the frontend. The editor
lists default/current values and distinguishes unchanged defaults, overrides and custom keys. It can
restore one key or reset a language without affecting other languages or writing to the PHP files.
Language routing metadata cannot be overridden. Literal defaults are indexed without executing theme
PHP. New keys work with `{zThis z="your-key"}` in Smarty or `$zThis->value('your-key')` in PHP.
Both applications own their controllers, templates, classes and assets in their `_apps/` folders.

### Shared table filters

Every admin `zTable`, including media, SQL results and server-paged database rows, has the same
compact toolbar combining search, an Add filter popup and the page-size selector. The popup keeps
field, operator and value controls out of the table toolbar. Conditions combine with AND and can be removed individually or cleared together.
Text, exact choices, numbers, dates and empty values use appropriate controls; search, sorting and
pagination remain available. Page/product categories now live in this bar alongside template, status
and creation date filters. Database row filters run on the server across the entire table.

Applications can declare column types with `data-z-filter-type="number|date|select"` on `<th>`,
exclude action columns with `data-z-filter="off"`, and provide extra properties through the table's
JSON `data-z-filters` attribute. Each extra field specifies `key`, `label`, `column`, `type`, and
optionally a cell `attribute`, `multiple` category values or explicit `options`.

### Checks

With Docker running:

```sh
docker compose exec -T web php tests/templates.php
docker compose exec -T web php tests/apps.php
docker compose exec -T web php tests/app-packages.php
docker compose exec -T web php tests/legacy-apps.php
docker compose exec -T web php tests/updater-cache.php
docker compose exec -T web php tests/app-catalog.php
docker compose exec -T web php tests/table-filters.php
node tests/table-filters.cjs
node tests/notification-capture.cjs
```

The installer integration check requires credentials permitted to create/drop a disposable database:

```sh
docker compose exec -T -e UZ_TEST_HOST=db -e UZ_TEST_USER=root -e UZ_TEST_PASSWORD=root web php tests/app-installation.php
docker compose exec -T -e UZ_TEST_HOST=db -e UZ_TEST_USER=root -e UZ_TEST_PASSWORD=root web php tests/application-data.php
```

It creates a random test database and removes it afterwards. Test and example folders are excluded
from release archives.

`tests/upgrade-app-layout.php <old-zip> <new-zip>` additionally exercises the 0.4.8 updater against a
staged 0.4.9 package in a disposable installation and database. It uses an ephemeral test signing key,
local package transport, and checks that the theme, configuration, media and custom applications survive.
The production release key is never changed by this test.
