# Lost & Found

## Project Description

A web-based Lost & Found system built with Laravel to replace manual logbooks and scattered announcements with a centralized, role-based item reporting and recovery platform. Designed for Students and Faculty/Administrators, the system enables users to log lost or found items, manage item records and categories, submit ownership claims with identifying proof, and track item statuses through a structured verification workflow. Once claims are reviewed and validated, items progress cleanly through status stages (Reported, Claim Pending, Verified, and Returned/Closed) while keeping users informed and protecting items from fraudulent claims.

## Developers

NICOLE VALLADOR- Project Analyst / Coordinator

JHON REINER MENESES- Security and Quality Tester

JOSHUA CALISIN- Project Organizer & Researcher

JOVIL ORANDAIN- Database & Role Designer

ALIESA CONDENO- Backend & Model Developer

Course: CC106 | Program/Year/Block: BSIS/3/B

## Features

- User authentication and protected routes.

- Create, read, update, and delete (CRUD) lost and found item records.

- Role-based access control (RBAC) with dedicated dashboards and permissions for Students and Faculty/Administrators.

- Claimant proof protection and verification workflow for validating ownership before release.

- Lifecycle status monitoring across Reported, Claim Pending, Verified, and Returned/Closed stages with status notifications.

- Search and filtering by category, date, location, and status.

## Requirements

- PHP 8.5 or newer, subject to composer.json requirements
- Composer 2
- MySQL or compatible database supported by the project
- Node.js and npm compatible with package.json (if frontend assets require them)
- Git
- Laravel Herd (optional) or another compatible PHP environment

## Local Installation

### 1. Clone the repository

```bash
git clone https://github.com/USERNAME/REPOSITORY-NAME.git
cd REPOSITORY-NAME
```

Replace the placeholders with the actual repository details.

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment configuration

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Windows Command Prompt:

```cmd
copy .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Start MySQL using your local database service (for example, XAMPP). Create an empty database named `project_db` using phpMyAdmin or another MySQL client. Edit `.env`:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_proj
DB_USERNAME=root
DB_PASSWORD=
```

Use your actual local credentials and port. The blank password is only an example for a local development environment. Set APP_URL to your Herd site URL if using Herd.

### 6. Initialize the database

For projects using complete migrations:

```bash
php artisan migrate
```

If the project includes working seeders, run:

```bash
php artisan db:seed
```

For projects using an SQL dump instead, import the documented sanitized SQL file into the empty database using phpMyAdmin. Do not also run migrations that create the same tables. Developers must specify the actual supported method and remove the unused alternative.

### 7. Install frontend dependencies and build assets

If the project uses npm and Vite:

```bash
npm install
npm run build
```

If a committed package-lock.json is available, `npm ci` may be used instead of `npm install`. For live frontend development, run `npm run dev` in a separate terminal instead of building assets.

### 8. Create the storage link (if required)

```bash
php artisan storage:link
```

Required only if the application serves files from the public storage disk.

### 9. Run the application

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser. Keep the terminal running.

Alternatively, if using Laravel Herd, park or link the project in Herd and open the assigned `.test` URL. Running `php artisan serve` is not necessary when Herd is serving the application.

## Test Accounts
•	Faculty Account
•	Role: Faculty (manages items, reviews claims, and updates item statuses).
•	Email: aliesacondeno@gmail.com
•	Password: 12345678

•	Student Account
•	Role: Student (reports lost items, browses found items, submits claims, and tracks status).
•	Email: student@catsu.edu.ph
•	Password: password123


## Screenshots

[Replace these paths with actual screenshots committed to the repository.]

![Login page] ![alt text](<Screenshot 2026-12-10 132458.png>)
![Dashboard] ![alt text](image.png)
![Record listing] ![alt text](<Screenshot 2026-12-10 133042.png>)

## Troubleshooting

| Problem                           | Solution                                                                         |
| --------------------------------- | -------------------------------------------------------------------------------- |
| Missing vendor/autoload.php       | Run composer install.                                                            |
| No application encryption key     | Create .env and run php artisan key:generate.                                    |
| Database connection refused       | Start MySQL and verify host and port.                                            |
| Access denied for database user   | Check local database credentials.                                                |
| Unknown database                  | Create the database named in .env.                                               |
| Table not found                   | Complete the documented database initialization.                                 |
| Vite manifest not found           | Run npm install and npm run build, if using Vite.                                |
| Configuration changes not applied | Run php artisan config:clear.                                                    |
| Internal server error             | Inspect storage/logs/laravel.log locally; do not publish sensitive log contents. |

## Verification

After installation, verify login (if implemented), create a sample record, view it, update it, delete it, and confirm that validation and access restrictions work.

## Known Limitations

[Document incomplete features or known issues honestly.]

## Acknowledgments

[Credit templates, libraries, and external assets used, including relevant licenses.]
