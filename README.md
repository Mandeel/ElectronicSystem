# Student Label Creator (PHP)

A small local website that does what `main2.py` did: read a student list from an
Excel file (Name, Stage, Department) and produce printable "name card" labels
with the faded university logo as a watermark.

## 1. Requirements
- PHP 7.4+ installed (`php -v` to check)
- [Composer](https://getcomposer.org/) installed

## 2. Install the Excel-reading library
From inside this folder, run:

```
composer require phpoffice/phpspreadsheet
```

This creates a `vendor/` folder (not included here) that `index.php` needs.

## 3. Run it locally
```
php -S localhost:8000
```

Then open http://localhost:8000 in your browser.

## 4. Use it
1. Click "Choose file" and select your `.xlsx` (e.g. `fuel stdns.xlsx` or
   `drilling students.xlsx`), with headers in row 1 and data starting at row 2:
   column A = Name, column B = Stage, column C = Department.
2. Click "Generate Labels" — the page renders one card per student, two per
   row, each with the faded watermark behind the text (matching the look of
   `template.png` / `label_bg.png`).
3. Click "Print / Save as PDF" (top right) to open the browser print dialog —
   choose "Save as PDF" there to get a PDF, or print directly, just like the
   Word → PDF step in `main2.py`.

## Deploying to Fly.io
This project includes a `Dockerfile` and `fly.toml` so Fly can build it
(plain PHP with no vendor/ folder isn't auto-detected — the Dockerfile fixes
that). From inside this folder:

```
fly launch --copy-config --name electronicsystem --region iad
```

If it already created the app earlier and just failed to detect the runtime,
you can instead run:

```
fly deploy
```

Fly will build the Docker image (installing PhpSpreadsheet via Composer
inside the image itself — you don't need `vendor/` locally for this), then
serve the app on port 80 via Apache. No extra configuration needed.

## Notes / things you can tweak
- `assets/watermark.png` is the logo used as the faint background image;
  replace it with a different file if you want another watermark.
- Label size/columns/colors live in `style.css` (`.label-grid`, `.label`).
- If you'd rather have 3-per-row or a different label size, change
  `grid-template-columns` in `style.css`.
- This reads whatever `.xlsx`/`.xls` file you upload each time — no need to
  hardcode a filename like the Python scripts did.
