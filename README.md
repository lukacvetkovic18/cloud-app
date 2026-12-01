# CloudApp

CloudApp is a web-based file storage and management application built with Laravel 11 and MySQL. It provides personal file storage, configurable storage quotas and role-based access control for users and administrators.

The project was developed as a PHP/Laravel technical assignment. It uses Laravel's MVC architecture, Eloquent ORM, Blade templates and a custom responsive Bootstrap interface.

![CloudApp dashboard](docs/screenshots/dashboard.png)

## Features

- Username and password authentication, logout and login rate limiting.
- Three roles: `super_admin`, `admin` and `user`. An account can have multiple roles.
- File upload, download and deletion, with private local storage.
- Drag-and-drop uploads, supported file format icons and user-friendly validation messages.
- Per-user storage quotas, usage indicators and available storage calculations.
- File ownership restrictions and an **Added By** column for privileged accounts.
- User creation, editing, role assignment and deletion according to permissions.
- Personal profile editing and password changes with current-password confirmation.
- Role-aware dashboard with statistics, recent files and quick actions.
- File and user lists paginated at five records per page.
- Responsive desktop and mobile layouts.

## Technology stack

| Layer | Technology |
| --- | --- |
| Backend | PHP, Laravel 11 |
| Database | MySQL |
| ORM | Eloquent |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, CSS, vanilla JavaScript |
| File storage | Laravel local filesystem (private disk) |
| Dependency management | Composer |

The frontend uses Bootstrap and Bootstrap Icons through a CDN and custom assets in `public/`. Node.js, npm and a Vite build are not required to run the application. An internet connection is needed to load the CDN assets.

## Installation

### Prerequisites

- PHP 8.2–8.4 (developed with PHP 8.4.1), with the extensions required by Composer and Laravel, including PDO MySQL and Fileinfo.
- Composer 2.
- A running MySQL server and a database account with permission to create tables.
- Git.

### 1. Clone the repository

Copy the repository's HTTPS URL from GitHub and run the following, replacing the placeholder with that URL:

```bash
git clone https://github.com/lukacvetkovic18/cloud-app.git cloud-app
cd cloud-app
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure MySQL

Create a new database using a MySQL client, for example:

```sql
CREATE DATABASE cloudapp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update the corresponding settings in `.env` (use your own database credentials):

```dotenv
APP_NAME=CloudApp
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cloudapp_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

Keep the generated `APP_KEY` and the remaining settings from `.env.example`. If a `DB_URL` is configured, make sure it does not point to another database.

### 3. Initialize the database

```bash
php artisan config:clear
php artisan migrate --seed
```

The migrations create the application tables. The seeders populate roles, allowed file extensions and local demonstration accounts. Run this against a new development database; demo seeding may reset the roles of existing demo accounts.

### 4. Configure PHP upload limits

The application allows files up to **100 MiB**. To support uploads of that size, locate your active PHP configuration:

```bash
php --ini
```

Set the following in the `php.ini` used by your web server or PHP development server:

```ini
upload_max_filesize = 100M
post_max_size = 110M
```

Restart the PHP server after changing these values. The POST limit is larger to allow for multipart form overhead. If using a separate web server or reverse proxy, its request size limit must also permit these uploads.

### 5. Start the application

```bash
php artisan serve --host=localhost --port=8000
```

Open [http://localhost:8000](http://localhost:8000) and sign in with a demonstration account. Ensure `storage/` and `bootstrap/cache/` are writable by PHP.

## Demo accounts

The following accounts are intended for local evaluation after running the seeders on a fresh database.

| Username | Password | Roles |
| --- | --- | --- |
| `superadmin` | `password` | Super Admin |
| `admin` | `password` | Admin |
| `user` | `password` | User |
| `multiuser` | `password` | Admin, User |

These are demonstration credentials only, not production credentials. Screenshots show additional example accounts and uploaded files created during manual testing; those records are not automatically included in a fresh installation.

## Role permissions

| Permission | Super Admin | Admin | User |
| --- | :---: | :---: | :---: |
| Upload files | Yes | Yes | Yes |
| View, download and delete own files | Yes | Yes | Yes |
| View, download and delete other users' files | Yes | Yes | No |
| View all users and their available storage | Yes | Yes | No |
| Create regular users | Yes | Yes | No |
| Edit regular users and their storage limits | Yes | Yes | No |
| Edit privileged accounts | Yes | No | No |
| Assign roles | Yes | No | No |
| Delete other non-super-admin accounts | Yes | No | No |
| Edit own profile and password | Yes | Yes | Yes |
| View personal storage usage | Yes | Yes | Yes |

Accounts can hold multiple roles, with privileged permissions taking precedence. Administrators may manage regular accounts but cannot assign roles or edit privileged accounts. Super administrators cannot delete their own account, delete other super administrators or remove an existing super administrator's `super_admin` role. These restrictions are application design decisions to protect privileged accounts.

## Storage and upload rules

- Default storage quota: **3 GiB** per user, configurable by authorized administrators.
- Maximum individual upload: **100 MiB**.
- Storage sizes are recorded in bytes; the interface displays MiB and GiB.
- Available storage is calculated as the storage limit minus the sum of the user's file sizes, clamped to zero.
- Uploads exceeding the available quota are rejected. Administrators cannot reduce a user's quota below current usage.
- Allowed formats are defined in the database: `csv`, `docx`, `jpg`, `mp3`, `mp4`, `pdf`, `png`, `txt`, `xlsx`, `zip`.
- The backend checks the original extension and detected file type. Browser validation provides early feedback for oversized files, but does not replace server-side checks.
- Files are stored using generated paths on the private local disk, under `storage/app/private/uploads/` with the standard local disk configuration. Downloads are served through authorized controller actions; no `storage:link` is required.

## Database architecture

| Table | Purpose |
| --- | --- |
| `users` | Account details, hashed passwords and storage limits |
| `roles` | Available application roles |
| `role_user` | Many-to-many association between users and roles |
| `allowed_extensions` | Supported file formats, MIME metadata and icon paths |
| `files` | File owner, format, original filename, storage path, disk, MIME type and size |

Laravel also uses framework tables for sessions, cache and queued jobs.

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : has
    ROLES ||--o{ ROLE_USER : assigned_through
    USERS ||--o{ FILES : owns
    ALLOWED_EXTENSIONS ||--o{ FILES : classifies
```

## Application structure

```text
app/
  Http/Controllers/     Authentication, dashboard, files, users and profile
  Http/Middleware/      Custom role middleware
  Models/               Eloquent models and relationships
  Policies/             File and user authorization rules
bootstrap/              Application and middleware configuration
database/
  factories/            User and file metadata factories
  migrations/           Database schema
  seeders/              Roles, supported formats and demo accounts
public/
  css/                  Custom application styling
  icons/files/          File extension SVG icons
resources/views/        Blade layouts, partials and pages
routes/web.php          Web routes and middleware groups
storage/app/private/    Private local storage (runtime data)
```

The application uses custom middleware for role-based route access and policies for resource-level authorization. Eloquent relationships model file ownership and multiple roles. Uploads use a database transaction and a user-row lock to serialize quota checks for concurrent uploads. Passwords are hashed using Eloquent casts, login regenerates the session, logout invalidates it, and forms use CSRF protection.

Factories support development and testing. `FileFactory` creates metadata only; it does not write physical files and should not be used to seed downloadable files without creating matching storage objects.

## Screenshots

### Authentication

![Login page](docs/screenshots/login.png)

### File management

**Administrator view:** includes file ownership, download and delete actions, and pagination.

![Administrator file list](docs/screenshots/files.png)

**Regular user view:** restricted to the authenticated user's files.

![Regular user file list](docs/screenshots/user-files.png)

### File upload

![Upload page and supported file formats](docs/screenshots/upload.png)

### User management

![User management and storage quotas](docs/screenshots/users.png)

<details>
<summary>Create user form</summary>

![Create user form](docs/screenshots/create-user.png)

</details>

### Profile and mobile interface

![Profile and personal storage overview](docs/screenshots/profile.png)

<img src="docs/screenshots/mobile.png" alt="Responsive mobile dashboard" width="320">

## Manual verification

The application was manually tested during development, including authentication, role restrictions, file ownership, uploads and downloads, deletion, storage quotas, pagination, profile updates and responsive navigation. Automated feature tests were not a requirement of the assignment and are not claimed as part of this verification.

To evaluate the application, sign in with the different demo accounts, upload supported files, try an unsupported format and an oversized file, and confirm that a regular user cannot manage another user's files. Create a user with multiple roles as a super administrator and check the available storage before and after uploading or deleting a file.

## Scope and limitations

- This is a local-storage implementation, not an integration with an external cloud object storage service.
- Database transactions cannot roll back filesystem deletions; stronger recovery and reconciliation would be appropriate in production.
- File type validation is not malware scanning.
- Laravel 11 is used to meet the assignment requirement. A production deployment should use a currently supported framework release, disable debug output, use HTTPS and provision strong credentials instead of demo accounts.

## Development commands

```bash
php artisan --version
php artisan route:list
php artisan migrate:status
composer validate
composer audit
./vendor/bin/pint --test
```

Do not commit `.env`, private uploads, logs, generated caches or installed dependencies. Keep `composer.lock`, `.env.example`, migrations, seeders and the application assets in version control.
