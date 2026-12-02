# Duo 2 - UCC IT Portal (Laravel PWA)

GitHub repository: https://github.com/The-Azure-Coder/uccit_php_pwa_duo2_F2026

## Team

- Nicolos Smith : 20253891
- Tyrese Morgan : 20253308

## Requirements

- PHP 8.3 or newer with the extensions required by Composer (including PDO and the driver for your database)
- Composer
- Node.js 20.19 or newer in the 20.x line, or Node.js 22.12 or newer, and npm
- SQLite (the example default), or MySQL/MariaDB if configured in `.env`

## Local setup

From the project directory in Windows PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
# For the default SQLite configuration, create the database file if missing:
if (-not (Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>. Do not overwrite an existing `.env` file. The example uses SQLite; if using MySQL, create the database first and set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local server. Keep `.env` private and out of Git. Seeding creates sample data and the demo admin account; review existing data before running seeders on a populated database.

## Admin demonstration login

After seeding a fresh database:

- Email: `tyresemorgan@gmail.com`
- Password: `Pa$$word01`

This is a demonstration account; change the credentials for any real deployment.

## Contributions

### Phase 1 ? original contribution table

| Task / contribution | Group member |
| --- | --- |
| Create repository scaffold, issue workflow, README shell, and Git hooks | Tyrese Morgan |
| Confirm Moodle deadline and calendarize milestones | Tyrese Morgan |
| Set up MySQL connection in root `config.php` | Tyrese Morgan |
| Design schema, seed data, export, and verify import | Nicolos Smith |
| Implement PDO Database and Course classes; public course pages | Tyrese Morgan |
| Create shared header, navigation, footer, and stylesheet | Tyrese Morgan |
| Implement portal design in CSS | Tyrese Morgan |
| Implement Staff class and public staff directory | Nicolos Smith |
| Build admissions page and shared responsive layout | Tyrese Morgan |
| Build contact form and message persistence | Nicolos Smith |
| Implement login, session guard, remember-email cookie, and logout | Tyrese Morgan |
| Implement admin course CRUD | Tyrese Morgan |
| Implement staff photo upload and deletion | Nicolos Smith |
| Run security, integration, and clean-clone acceptance review | Tyrese Morgan |
| Capture and verify the required assignment screenshots | Nicolos Smith |
| Complete README documentation and submission evidence | Nicolos Smith |

### Phase 2 ? Laravel and PWA task assignments

The assignments below reflect the Asana task owners and should be reviewed by both members to record actual contributions accurately.

| Task / contribution | Assigned member |
| --- | --- |
| Laravel setup, authentication, GitHub, migrations, models and seeders | Tyrese Morgan |
| Blade layout, navigation, public courses and JSON API | Tyrese Morgan |
| Public staff directory | Nicolos Smith |
| Admissions and social media | Tyrese Morgan |
| Contact HOD form and admin messages | Nicolos Smith |
| Protect admin routes and manage courses | Tyrese Morgan |
| Admin staff photos and deletion | Nicolos Smith |
| PWA manifest and installability | Tyrese Morgan |
| Service worker and offline page | Tyrese Morgan |
| Integration and rubric verification | Tyrese Morgan |
| README, AI statement, prompt log and screenshots | Nicolos Smith |
| Demonstration and submission preparation | Tyrese Morgan |

## AI use statement and prompt log

AI assistance was used to break down tasks and write tests against the assignment's acceptance criteria. AI also assisted with Laravel project review and troubleshooting.

## prompt log

1. Map the scenario and marking rubric to project tasks, ownership, milestones, and acceptance criteria.
2. Write automated tests of PHP classes, forms, authentication, and upload behavior against the scenario and rubric.
3. Migrate the Phase 1 IT Portal design, CSS to the Laravel application.

## Certification statement

I CERTIFY THAT I HAVE NOT GIVEN OR RECEIVED ANY UNAUTHORIZED ASSISTANCE ON THIS ASSIGNMENT.
