# HARDIS

**Hardware Inventory and Resource Database Information System**

**Course:** IT311 – Information Assurance and Security  
**Section:** IT3R2  
**Group:** Group 2

---

## Project Overview

HARDIS is a web-based hardware inventory management system designed to help business owners and inventory staff manage hardware records, monitor stock quantities, manage user accounts, and protect inventory information through various security features.

## Technologies Used

- PHP 8.5.12
- Laravel 13.45.0
- Laravel Breeze
- HTML
- CSS
- Tailwind CSS
- JavaScript
- SQLite
- Vite

---

## System Requirements

Before installing the system, ensure that the following are installed:

- PHP
- Composer
- Node.js and NPM
- Git
- SQLite
- PHP extensions (`pdo_sqlite` and `sqlite3`)

---

## Installation and Setup

### Step 1: Obtain the Source Code

Clone the GitHub repository or extract the downloaded ZIP file.

Open the project folder in Visual Studio Code and navigate to the Laravel application directory.

```bash
cd IAS
```

Make sure the terminal is inside the directory containing the `artisan` file.

### Step 2: Install Dependencies

Install the required PHP and JavaScript dependencies.

```bash
composer install
npm install
```

### Step 3: Configure the Environment

Create the `.env` file from `.env.example`.

**Git Bash:**

```bash
cp .env.example .env
```

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Ensure that the `.env` file uses SQLite.

```env
DB_CONNECTION=sqlite
```

Remove or comment out any `DB_DATABASE` setting that points to a different database location.

### Step 4: Create the SQLite Database Files

HARDIS uses two separate SQLite database files.

| Database File | Connection | Purpose |
| --- | --- | --- |
| `database/database.sqlite` | `sqlite` | Stores users, inventory, categories, and audit logs. |
| `database/backup_history.sqlite` | `backup` | Stores backup history and automatic backup settings. |

Both database files must exist before running the migrations.

**Git Bash:**

```bash
touch database/database.sqlite
touch database/backup_history.sqlite
```

**Windows PowerShell:**

```powershell
New-Item database/database.sqlite -ItemType File
New-Item database/backup_history.sqlite -ItemType File
```

Skip the creation commands for files that already exist.

### Step 5: Run Database Migrations and Seeders

For a fresh installation, execute:

```bash
php artisan migrate:fresh --seed
```

This initializes the database tables and creates the default test accounts, inventory categories, and sample hardware records.

#### Important: Resetting the Backup History Database

The `backup_history.sqlite` database uses a separate database connection named `backup`.

Running `php artisan migrate:fresh --seed` alone does not reset the existing backup history database in the current implementation.

If the backup history database contains an outdated table structure, stop the Laravel server and task scheduler, delete the existing file, and create a new empty SQLite file before running the migrations.

**Git Bash:**

```bash
rm database/backup_history.sqlite
touch database/backup_history.sqlite
```

**Windows PowerShell:**

```powershell
Remove-Item database/backup_history.sqlite
New-Item database/backup_history.sqlite -ItemType File
```

After recreating the file, run:

```bash
php artisan migrate:fresh --seed
```

> [!WARNING]
> Perform this procedure only for fresh installations or intentional database resets. It deletes existing backup history and settings. The `migrate:fresh` command also deletes existing main database records. Preserve important data before proceeding.

### Step 6: Clear Application Caches

```bash
php artisan optimize:clear
```

---

## Running the System

Open three separate terminals inside the Laravel application directory.

### Terminal 1: Laravel Development Server

```bash
php artisan serve
```

Starts the Laravel application.

### Terminal 2: Vite Development Server

```bash
npm run dev
```

Loads the required frontend assets, including CSS and JavaScript.

### Terminal 3: Automatic Backup Scheduler

```bash
php artisan schedule:work
```

Allows the system to execute scheduled automatic backups.

### Access the System

Open the following URL in your web browser:

**http://127.0.0.1:8000**

> [!IMPORTANT]
> Keep all three terminals running while using or demonstrating the system. The Laravel task scheduler must remain operational for scheduled automatic backups to execute.

---

## Default Test Accounts

The following accounts are automatically created by the database seeder.

|     Role    |    Name       |        Email        |   Password |
| ----------- | --------------|---------------------| ---------- |
| Super Admin | Carla Mendoza | `super@example.com` | `password` |
| Admin       | Ben Santos    | `admin@example.com` | `password` |
| Staff       | Ana Reyes     | `staff@example.com` | `password` |

> [!NOTE]
> These accounts are intended for testing and demonstration purposes only. Default passwords must be replaced with strong passwords before actual business deployment.

---

## User Roles and Permissions

### Super Admin

- Manage hardware inventory records.
- Create and manage item categories.
- Create Admin and Staff accounts.
- Suspend, reactivate, and delete Admin and Staff accounts.
- Monitor activity and account security logs.
- Create manual database backups.
- Configure automatic backup schedules.
- Download, delete, and restore database backups.

### Admin

- Manage hardware inventory records.
- Create and manage item categories.
- Register Staff accounts.
- Suspend and reactivate Staff accounts.
- Monitor activity and account security logs.
- Cannot create Admin or Super Admin accounts.
- Cannot delete user accounts.

### Staff

- View hardware inventory records.
- Perform stock-in and stock-out operations.
- View personal audit logs.
- Cannot create user accounts or item categories.
- Cannot access administrative backup functions.

---

## Implemented Security Features

| No. | Security Feature | Description |
| --- | --- | --- |
| 1 | Secure Login | Stores passwords using salted password hashing. |
| 2 | Password Rules and Lockout | Implements password requirements and a 60-second lockout after five failed login attempts. |
| 3 | Role-Based Access Control | Restricts system access according to assigned user roles. |
| 4 | Audit Logging | Records system activities and account security events. |
| 5 | Intrusion Alert | Notifies administrators of suspicious failed login attempts. |
| 6 | AES Encryption | Encrypts audit log action records using AES-256-CBC. |
| 7 | Backup and Restore | Supports manual and automatic backups and password-confirmed database restoration. |
| 8 | Input Validation and SQL Injection Protection | Uses input validation and parameterized database queries to help prevent SQL injection. |

### Additional Security Features

- Account suspension and reactivation.
- Account deletion by the Super Admin.
- Login restrictions for suspended accounts.
- Session revocation for suspended accounts.
- Preservation of historical audit records.
- Password confirmation before database restoration.

---

## Backup and Restore

The Backup & Restore feature is accessible only to the Super Admin.

### Manual Backup

1. Log in using the Super Admin account.
2. Navigate to the Backup & Restore page.
3. Select **Create Backup Now**.
4. Verify that the generated backup appears in the backup history.

### Automatic Backup

1. Navigate to the Backup & Restore page.
2. Enable automatic backup.
3. Select the preferred backup frequency:
   - Daily
   - Weekly
   - Monthly
4. Configure the preferred backup time.
5. Configure the backup retention period.
6. Save the automatic backup settings.
7. Ensure that the Laravel task scheduler is running.

```bash
php artisan schedule:work
```

### Database Restoration

1. Navigate to the Backup & Restore page.
2. Select the desired backup file.
3. Select **Restore**.
4. Enter the Super Admin password for confirmation.
5. Verify that the database records have been restored to their previous state.

---

## Default Sample Data

### Inventory Categories

- Other
- Laptop
- Keyboard
- Monitor
- Printer

### Sample Hardware Records

|      Hardware      | Category | Serial Number | Location  | Quantity |
| ------------------ | -------- | ------------- | --------- | -------- |
| Dell Latitude 5440 | Laptop   | SN-1001       | IT Room   |   1      |
| Logitech MX Keys   | Keyboard | SN-1002       | IT Room   |   1      |
| LG 27" Monitor     | Monitor  | SN-1003       | Storage A |   1      |
| HP LaserJet Pro    | Printer  | SN-1004       | 2nd Floor |   1      |

All sample hardware records have an initial status of `in_stock`.

---

## Troubleshooting

| Problem | Solution |
| --- | --- |
| SQLite database file not found | Create both SQLite database files as described in the installation instructions. |
| Backup history table already exists | Follow the backup history database reset procedure for an intentional reset. |
| Application key missing | Run `php artisan key:generate` for a new installation. |
| Composer dependencies missing | Run `composer install`. |
| Vite manifest not found | Run `npm install` and `npm run dev`. |
| Automatic backup not working | Ensure `php artisan schedule:work` is running and verify the configured schedule and time zone. |
| Application changes not reflecting | Run `php artisan optimize:clear`. |

---

## Project Members

|          Member      |       Role      |
| ---------------      | --------------- |
| Vincent S. Calimutan | Project Manager |
| Aldren O. Restauro   | Programmer      |
| Shadrock S. Tan      | Tester          |
| Carl Gibson Sabal    | Programmer      |

---

Developed as a Performance Integration Task (PIT) for **IT311 – Information Assurance and Security**.

**Group 2 | IT3R2**