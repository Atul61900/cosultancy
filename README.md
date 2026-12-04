# cosultancy

## Running the site locally

The public site is Vite/React, while `/admin`, `/site-management` and `/api` are served by Laravel. **Start both**, otherwise the admin sign-in page returns a 500 error.

```bash
npm run dev:all
```

That starts Laravel on `http://127.0.0.1:8173` and Vite on `http://localhost:5173`. Prefer two terminals? Run `npm run backend` and `npm run dev` separately.

- Public site: `http://localhost:5173`
- Admin sign-in: `http://localhost:5173/site-management`
- Admin panel: `http://localhost:5173/admin`

## Test preparation content (IELTS, TOEFL, GMAT, GRE, SAT)

All copy on `/test-preparation` lives in the database and is edited from the admin panel:

1. Sign in at `/site-management`, then open **Content → Test Preparation** (`/admin/test-preparation`).
2. Edit the page header, intro, notice, call-to-action and every test using the text boxes and textareas.
3. Save. The public page reads the saved copy from `GET /api/test-prep`.

First-time setup:

```bash
php artisan migrate
php artisan db:seed --class=TestPrepSeeder
```

(The main `DatabaseSeeder` also calls `TestPrepSeeder`, so `php artisan migrate --seed` works on a fresh install.)

Admin textarea conventions:

- Paragraphs: separate with a blank line.
- Bullets and notes: one item per line.
- Quick stats: one per line as `Label | Value`.
- Tables: column headings on one line separated by `|`; one row per line with cells separated by `|`.

Tests can be hidden by setting their status to **Draft**, and sections can be added or removed inside each test. Re-running the seeder refreshes the sample copy and overwrites admin edits to these tables. 
