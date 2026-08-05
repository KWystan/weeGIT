# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Repository layout

- This is a standard flat Laravel 12 app at the repo root. **All `artisan`, `composer`, and `npm` commands run from the repo root.**
- Despite the "weeGIT" name, this is **not a Git application**. It is a lost-and-found / item-claims system for West Visayas State University (WVSU): users report found items, browse unclaimed items, and submit claims; admins manage users/items/claims and transition claim statuses.

## Commands (run from repo root)

```bash
# First-time setup
cp .env.example .env
composer install
npm install
php artisan key:generate

# Dev servers
php artisan serve          # backend only
npm run dev                # Vite dev server
composer run dev           # serve + queue:listen + pail + vite concurrently

# Frontend production build
npm run build

# Tests
composer test                          # php artisan config:clear && php artisan test
php artisan test --filter=TestName     # run a single test

# Code style (Laravel Pint, default Laravel preset — no JS linter/formatter configured)
./vendor/bin/pint
```

## Architecture

Classic Laravel MVC backend + **Inertia + React (Tailwind v3) frontend**. Controllers keep all logic and return `Inertia::render('Page/Name', [...]);` — no JSON API, no Blade views for the UI (the only Blade file left is `resources/views/app.blade.php`, the Inertia root). The old Blade/Tailwind-2-CDN and Breeze Vue 3 stacks were deleted during the migration.

**Data flow:** HTTP request → `routes/web.php` → controller → Eloquent models → `Inertia::render('X/Y', $props)` → React page in `resources/js/Pages/X/Y.jsx` (resolved via `@/` alias = `resources/js`).

### Key structure
- **Controllers** (`app/Http/Controllers/`): `AdminController` and `UserController` are the two feature controllers (PascalCase method names like `FetchAllUsers()`). `Auth/AuthController` owns the username/password login and 2-step signup. No Breeze controllers remain.
- **Frontend** (`resources/js/`): `app.jsx` boots Inertia React. `Pages/` (Auth/, User/, Admin/) are the routes' pages; `Layouts/UserSidebar.jsx` + `Layouts/AdminSidebar.jsx` are the app shells; `Components/` holds shared pieces — `Flash.jsx` (reads shared `flash` prop → SweetAlert2 toast), `Confirm.jsx` (SweetAlert2 confirm wrapper for deletes/status changes), `ItemCard.jsx`, `Pagination.jsx`. FontAwesome is loaded via CDN in `app.blade.php`.
- **Authorization:** role checks are **inline in `routes/web.php` route closures** (`auth()->user()->UserType === 'admin' ? app()->make(AdminController::class)->...() : abort(403)`). The `CheckUserType` middleware exists but is not registered/used.
- **Models** (`app/Models/`): all use `wgt`-suffixed tables, PascalCase columns, string primary keys with `$incrementing = false`, `$keyType = 'string'`, `$timestamps = false`:
  - `User` → `userswgt` (PK `UserID`; `UserType` = `admin` | `user`)
  - `Item` → `itemswgt` (PK `ItemID`; `Status` = `Unclaimed` | `Claimed`)
  - `Claim` → `claimwgt` (PK `ClaimID`; `ClaimStatus` lifecycle `New` → `In Process` → `Claimed`/`Rejected`)
  - `Message` → `messageswgt` (PK `MessageID`) — in-app inbox notifications to claimants

### Domain logic
- Claim status transitions in `AdminController` (`updateStatusInProcess`, `updateStatusClaimed`, `updateStatusRejected`) each **auto-create a `Message`** to the claimer; `updateStatusClaimed` also flips the item to `Claimed`.
- IDs are generated (`PREFIX + 7 digits`, e.g. `USR1234567`) by a `generateCustomID(string $prefix, $model, string $column)` helper **duplicated verbatim** in `AuthController`, `UserController`, and `AdminController`.
- Cloudinary image upload goes through the shared `App\Services\CloudinaryService`, configured from `CLOUDINARY_URL` via `config('services.cloudinary.url')` (real value only in gitignored `.env`, blank in `.env.example`). Both `UserController::submitReport` and `AdminController::submitReport` call `$this->cloudinary->upload($file->getRealPath())` and store the returned `secure_url` (or `null` on failure — item still created, `Log::warning` emitted).

## Known gotchas

- **Migrations don't match the models.** Migrations create tables `users`/`items`/`claim`/`message` (no `wgt` suffix), while the models read/write the `*wgt` tables. `php artisan migrate` on a fresh DB provisions tables the app never uses; the app runs against a pre-existing/legacy `*wgt` database.
- **No checked-in database.** `.env` has `DB_CONNECTION=sqlite`; `database/database.sqlite` is gitignored and (in this checkout) was scaffolded with the `*wgt` tables + a seed user (`testuser` / `password123`, admin `admin` / `password123`) for smoke testing. Swap in the real legacy DB for production data.
- **Tests cover almost nothing.** The incompatible Breeze feature tests were deleted; only the two Laravel `ExampleTest`s remain (`tests/Feature/ExampleTest.php` hits `/login`, `tests/Unit/ExampleTest.php` is trivial). No tests exist for the domain logic, and `UserFactory`'s lowercase columns don't match the `User` model's PascalCase columns.
- **Auth is now username-based only.** Breeze's `routes/auth.php` was removed — `AuthController` owns `/login` (fields `Username`/`Password`), signup is 2-step (`/signup/step1` → session handoff → `/signup/step2`, WVSU `@wvsu.edu.ph` email gate, password needs 8-20 chars incl. one of `.?!@`). **No password reset or email verification** — deliberately dropped (they were dead server-side).
- **Mixed PHP style.** Hand-written controllers are untyped with PascalCase method names (`FetchAllUsers()`); no JS linter/formatter or CI is configured.

## Conventions

- PHP ^8.2 / Laravel 12. Frontend: React 18 + Inertia + Tailwind v3 (PostCSS build, brand teal `#009688` / `#0F9E99`, fonts Freeman + Fustat).
- When creating records, follow the existing `generateCustomID` + `$fillable` patterns rather than introducing auto-increment IDs.
- Validation is done inline via `$request->validate(...)`; feedback flashes back via `->withErrors([...])` / `->with('success', ...)`, shared as the `flash` Inertia prop by `HandleInertiaRequests` and rendered by `Flash.jsx` (SweetAlert2 toast). Destructive/status actions use `Confirm.jsx`.
- File uploads (item images) use Inertia `useForm` with a `files` array; the controllers upload via `App\Services\CloudinaryService` (signed, official `cloudinary/cloudinary_php` v3 SDK, URL from `config('services.cloudinary.url')`). No hardcoded credentials in source.
- The admin UI intentionally does **not** display users' plaintext passwords.
