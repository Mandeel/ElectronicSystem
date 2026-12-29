# نظام القسم — بطاقات أسماء الطلبة (Department System — Student Labels)

A small PHP web app that replaces the old `main.py` / `main2.py` scripts:
upload an Excel roster, and get printable name labels (with the university
crest watermarked behind each one) in the browser — no desktop Word/Python
step required.

It's built as the **first service in a small internal system**, not a
one-off script: there's a login, a dashboard, a SQLite database, and a
`config/services.php` registry so you can bolt on more services later
(attendance, grades, etc.) without restructuring anything.

## Requirements

- PHP 8.1 or later
- Extensions: `pdo_sqlite`, `zip`, `simplexml` (part of the `xml` package),
  and `mbstring` — all standard, and enabled by default on almost every
  PHP install including shared hosting. On a bare Debian/Ubuntu box you may
  need `apt install php-sqlite3 php-zip php-xml php-mbstring` explicitly.
- No Composer, no `npm install`, no external services — everything needed
  to read `.xlsx` files is written in plain PHP in `src/Core/XlsxReader.php`

## Running it locally

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000`. The first visit redirects you to **إنشاء
حساب المدير الأول** (create the first admin account) — after that you're
taken straight to the dashboard.

## Deploying online

1. Upload the whole project folder to your host.
2. Point the domain's **document root at the `public/` folder**. If your
   host doesn't let you change the document root (common on shared
   hosting), leave the root `.htaccess` in place — it transparently routes
   requests into `public/` for you, as long as `mod_rewrite` is on.
3. Make sure `storage/` is writable by PHP (`chmod -R 775 storage` is
   usually enough) — that's where `database.sqlite` and temporary uploads
   live.
4. Visit the site once to go through the first-admin setup.
5. If the site lives in a sub-folder instead of a domain root (e.g.
   `https://example.com/labels`), set `'base_url' => '/labels'` in
   `config/app.php`.

Student data stays in `storage/database.sqlite`. Back that file up the same
way you'd back up any database — it's the only thing that isn't
regenerable from an upload.

## Using the labels service

1. **قسم هندسة الحفر وإنتاج النفط والغاز → بطاقات أسماء الطلبة.**
2. Give the batch a title and upload an `.xlsx` roster. Column headers can
   be in any order and in English or Arabic — the importer recognizes
   `name`/`الاسم`, `department`/`القسم`, and `stage`/`المرحلة`.
3. Open the batch to review the roster, then **طباعة البطاقات** to open a
   print-ready sheet (2 labels per row, A4). The browser's print dialog's
   "Save as PDF" option produces a PDF without any extra setup.
4. Delete a batch any time — this does not touch the original Excel file,
   which is discarded right after import (only the parsed rows are kept).

## Deploying on Fly.io

The project now includes a `Dockerfile`, which is what Fly.io needs to
build and run it (it can't auto-detect plain PHP without one).

1. From the project folder, run:
   ```bash
   fly launch
   ```
   It will detect the `Dockerfile` this time, ask for an app name/region,
   and generate a `fly.toml`. When it asks about a Postgres/Redis/etc.
   database, decline — this app uses SQLite, no external database needed.

2. **Important: attach a persistent volume.** Fly.io's container
   filesystem is wiped on every redeploy, and `storage/database.sqlite` is
   the only copy of your student data — without a volume, every deploy
   erases it. Create and mount one:
   ```bash
   fly volumes create app_storage --size 1 --region <your region>
   ```
   Then in the generated `fly.toml`, add:
   ```toml
   [mounts]
     source = "app_storage"
     destination = "/var/www/html/storage"
   ```

3. Make sure `fly.toml` has:
   ```toml
   [http_service]
     internal_port = 8080
   ```
   (matching the `EXPOSE 8080` / `CMD` in the Dockerfile).

4. Deploy:
   ```bash
   fly deploy
   ```

5. Visit the app's `*.fly.dev` URL — the first load takes you to
   **إنشاء حساب المدير الأول** (create the first admin account) just like
   running it locally.

If you redeploy later and the volume is attached correctly, your batches
and admin account persist; if it's missing, you'll be back at the setup
screen with an empty database.

## Project layout

```
config/            Settings and the services registry
database/          SQL schema (applied automatically on first run)
src/
  Core/            Config, Database (SQLite/PDO), Auth, Csrf, XlsxReader
  Services/Labels/ Business logic for the labels service
public/            Everything web-facing
  index.php        Dashboard
  login.php, setup.php, logout.php
  partials/        Shared header/footer chrome
  services/labels/ Routes for the labels service (index/upload/view/print/delete)
  assets/          CSS + the university crest images
storage/
  database.sqlite  Created automatically
  uploads/         Temporary holding spot for an upload mid-import
```

## Adding a new service later

This is the part meant for when you turn this into a multi-service system:

1. Create `public/services/<name>/` with its own `index.php` (and whatever
   else it needs) — copy the shape of `public/services/labels/` as a
   starting point.
2. Add the business logic under `src/Services/<Name>/`.
3. Add a table (or tables) to `database/schema.sql` if it needs storage.
4. Add one entry to `config/services.php`:

   ```php
   [
       'key'         => 'attendance',
       'title'       => 'سجل الحضور',
       'description' => '...',
       'url'         => '/services/attendance/index.php',
       'status'      => 'available',
   ],
   ```

The dashboard and the sidebar both read that file automatically — nothing
else needs to change, and existing services/data are untouched.

## Notes / things you may want to change

- **Authentication** is intentionally simple: one shared admin account
  (more can be added directly in the `users` table). If several staff
  members need their own logins, extend `Auth` with a users-management
  page.
- **Direct PDF export** isn't included — the browser's print-to-PDF covers
  it without adding a dependency. If you later want the server to generate
  PDFs itself (e.g. for emailing), a library like `dompdf` is the
  lightest-weight add via Composer.
- Label size, columns-per-row, and the 5&nbsp;MB upload limit are in
  `config/app.php` under `label` and `max_upload_bytes`.
- `config/services.php` ships with two "قيد الإعداد" (coming soon)
  placeholder entries (attendance, grades) just to show the pattern —
  edit or delete them whenever.
