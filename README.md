# BloomMeet

## Structure

- `database/schema.sql` — reference MySQL schema (also expressed as Laravel migrations below)
- `matchmaking/` — Python DBSCAN clustering job that writes `cluster_id` back to `users` (venv included, gitignored)
- `backend/` — full Laravel 13 app (Sanctum-authenticated API) with the dating-specific models/controllers/migrations added
- `frontend/` — full Next.js 16 app (App Router, Tailwind) with the `/matches` page and components added

All three are real, runnable scaffolds — not just hand-picked files. `backend/` and `frontend/` were generated with `composer create-project laravel/laravel` and `create-next-app`, then the dating-app-specific pieces were layered on top.

## Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env   # already done; edit DB_* to point at MySQL, see below
php artisan key:generate
php artisan migrate
php artisan serve       # http://localhost:8000
```

Ships with:
- Migrations for `users` (dating fields added via `add_dating_fields_to_users_table`), `interests`, `user_interests`, `matches`, `messages`
- Models: `User`, `Interest`, `MatchModel` (named to avoid PHP's `match` keyword), `Message`
- `UserProfileController` (show/update/destroy, gated by `UserPolicy`) and `MatchController` (suggestions by `cluster_id`, like/reject)
- Sanctum installed (`php artisan install:api` already run) — routes in `routes/api.php` are behind `auth:sanctum`

By default it runs on SQLite (`database/database.sqlite`) so `php artisan migrate` works with zero setup. To switch to MySQL, edit `backend/.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloommeet
DB_USERNAME=root
DB_PASSWORD=
```

then `php artisan migrate` again. `database/schema.sql` at the project root documents the same schema in raw SQL if you prefer to run it directly against MySQL instead of using the migrations.

## Frontend (Next.js)

```bash
cd frontend
npm install   # already done
npm run dev   # http://localhost:3000/matches
```

`NEXT_PUBLIC_API_URL` is set in `frontend/.env.local` to `http://localhost:8000/api` — update it if the backend runs elsewhere.

## Matchmaking (Python)

```bash
cd matchmaking
venv\Scripts\activate      # already created; on macOS/Linux: source venv/bin/activate
set DATABASE_URL=mysql+pymysql://user:pass@localhost/bloommeet
python cluster_users.py
```

Schedule it from Laravel (`backend/routes/console.php`):

```php
Schedule::exec('python3 /path/to/matchmaking/cluster_users.py')
    ->hourly()
    ->withoutOverlapping();
```

## Notes

- `frontend/` was generated with `create-next-app`'s own git repo; that nested `.git` was removed so it doesn't conflict if you `git init` at the project root.
- No project-root git repo exists yet — run `git init` at `f:\Projects\BloomMeet` when you're ready to start committing.
