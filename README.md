# Cent.SIS — Student Information System

A Student Information System for an elementary school (**Kindergarten to Grade 6**), built with plain
**PHP, MySQL, HTML, CSS and JavaScript**. No framework and no Composer packages, so every file can be
read, understood and changed.

> The old static prototype (HTML + browser storage, no database) is kept in `legacy-prototype/` for reference only.

---------------------------------------------------------------------

## 1. What you need

| Software | Notes |
|---|---|
| **XAMPP** (Apache + MySQL/MariaDB + PHP 8.0 or newer) | https://www.apachefriends.org — Windows, macOS or Linux |
| A web browser | Chrome, Edge or Firefox |

The fonts (Inter and Source Serif 4) load from Google Fonts. If the computer is offline, the system still
works and simply uses Georgia / system fonts.

## 2. Installation (XAMPP, step by step)

1. **Install XAMPP** and open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and next to **MySQL**. Both should turn green.
3. **Copy this whole project folder** into XAMPP's web folder:
   - Windows: `C:\xampp\htdocs\Cent.test.SIS`
   - macOS/Linux: `/opt/lampp/htdocs/Cent.test.SIS` (or `/Applications/XAMPP/htdocs/…`)
4. **Create the database with phpMyAdmin**
   1. Open **http://localhost/phpmyadmin**
   2. Click the **Import** tab.
   3. Click **Choose File** → select `database/cent_sis.sql` → scroll down → click **Import**.
      This creates the database `cent_sis`, all tables, the grade levels (Kindergarten–Grade 6), subjects, school years and the administrator account.
   4. *(Optional, recommended for testing)* Import `database/cent_sis_sample_data.sql` the same way.
      It adds 58 fictional students, 10 teachers, 8 sections, grades, attendance and 3 online applications.
5. **Check the database settings** in `config/config.php`. XAMPP's defaults are already filled in:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cent_sis');
   define('DB_USER', 'root');
   define('DB_PASS', '');      // empty on a fresh XAMPP
   ```
6. **Open the system:** **http://localhost/Cent.test.SIS/**

> Re-importing `cent_sis.sql` **erases** the `cent_sis` database and starts fresh.

## 3. Default accounts

| Role | Username | Password | Can do |
|---|---|---|---|
| Administrator | `admin` | `Admin@12345` | Everything |
| Registrar *(sample data)* | `registrar` | `Registrar@12345` | Students, enrollment, applications, promotion, sections, teachers (view), reports |
| Teacher *(sample data)* | `teacher1` … `teacher8` | `Teacher@12345` | Own classes only: grades for assigned subjects, daily attendance for their advisory section |

**Change the administrator password right after your first login** (click your name at the bottom of the sidebar).

Parents can apply without an account at **http://localhost/Cent.test.SIS/apply.php** (linked from the login page).
The registrar approves or rejects these in **Applications**.

## 4. What the system does

| Module | Where | Who |
|---|---|---|
| Dashboard (totals, students per grade, recent activity) | `dashboard.php` | All (teachers see their own classes) |
| Students: register, view, edit, search/filter, archive/restore | `students/` | Admin, Registrar (teachers: view own students) |
| Enrollment per school year, status tracking, duplicate prevention | `enrollment/index.php`, `form.php` | Admin, Registrar |
| Online applications → approve creates student + enrollment | `apply.php`, `enrollment/applications.php` | Public / Admin, Registrar |
| Promotion to the next grade (promote / retain / Grade 6 completes) | `enrollment/promote.php` | Admin, Registrar |
| Teachers (profile, login account, advisory & subject load) | `teachers/` | Admin (Registrar views) |
| Grade levels, sections, class lists, subject teachers | `sections/` | Admin, Registrar (teachers view own) |
| Grades by subject, quarter and school year | `grades/index.php` | Admin, assigned Teacher (Registrar views) |
| Class summary and printable **report card** | `grades/summary.php`, `report_card.php` | Admin, Registrar, own-section Teacher |
| Daily attendance, monthly summary, per-student history | `attendance/` | Adviser Teacher / Admin record; Registrar views |
| School years, subjects and curriculum | `settings/` | Admin |
| User accounts and roles | `users/`, `profile.php` | Admin (everyone can change their own password) |

Records are **archived or deactivated, never hard-deleted**, so grades and history stay intact.

## 5. Where is everything? (project map)

```
Cent.test.SIS/
├── index.php, login.php, logout.php   Entry point and login/logout
├── apply.php                          Public enrollment application form
├── dashboard.php, profile.php
├── config/
│   ├── config.php                     ← EDIT HERE: database login, school name, passing grade
│   └── database.php                   Database connection: db()
├── includes/
│   ├── bootstrap.php                  Loaded first by every page
│   ├── helpers.php                    e(), flash messages, CSRF, validators, formatting, icons
│   ├── auth.php                       Sessions, login, roles: require_role([...])
│   ├── queries.php                    Shared lookups (school years, sections, teacher access rules)
│   └── header.php / footer.php        Sidebar + top bar layout (menu per role is defined here)
├── students/  enrollment/  teachers/  sections/  grades/  attendance/  settings/  users/
│                                      One folder per module: index (list), form (add/edit), view
├── assets/
│   ├── css/style.css                  Design system (colors are variables at the top)
│   ├── css/login.css                  Split-screen login page
│   ├── js/app.js, js/login.js
│   └── images/                        Logo and school photo
├── database/
│   ├── cent_sis.sql                   Structure + starting data (import this first)
│   └── cent_sis_sample_data.sql       Optional demo data
└── legacy-prototype/                  Original static prototype (not used)
```

**How a typical page is built** (open `students/index.php` to see it):

1. `require_once '../includes/bootstrap.php';` – loads everything.
2. `require_role(['admin', 'registrar']);` – blocks anyone else.
3. Read filters, run a **prepared** query (`db()->prepare(...)->execute([...])`).
4. `require header.php` → print HTML using `e($value)` → `require footer.php`.

Every form posts with a hidden CSRF token (`csrf_field()` / `verify_csrf()`).

### Common changes

| I want to… | Edit |
|---|---|
| Change school name / address | `config/config.php` |
| Change the logo | Replace `assets/images/logo.png` and `favicon.png` |
| Change the login background photo | Replace `assets/images/school-gate.jpg` |
| Change theme colors | The `:root { … }` block at the top of `assets/css/style.css` and `login.css` |
| Change the passing grade | `PASSING_GRADE` in `config/config.php` |
| Add a menu item | The `$menu` array in `includes/header.php` |
| Add/remove subjects or change which grade takes what | Administration → Subjects |
| Start a new school year | Administration → School Years → add, then **Set as current**; create sections; run **Promotion** |

## 6. Database design

```
users ──< teachers >── sections >── grade_levels        school_years
                          │  └──< section_subjects >── subjects >──< grade_level_subjects >── grade_levels
guardians ──< students ──< enrollments (student + school year + grade + section) ──< grades
                                       └─────────────────────────────────────────< attendance
enrollment_applications (public form)      activity_log (dashboard "Recent activity")
```

* `enrollments` has a **unique key on (student, school year)**: a student can never be enrolled twice in the same year.
* `grades` is unique per (enrollment, subject, quarter) with a `CHECK` that grades stay between 0 and 100.
* `attendance` is unique per (enrollment, date).
* Sections are unique per (school year, grade level, name). Foreign keys protect related records.
* Passwords are stored with `password_hash()` (bcrypt) and checked with `password_verify()`.

## 7. Security that is built in

* Prepared statements everywhere (SQL injection protection); output escaped with `e()` (XSS protection).
* Server-side validation on every form; the browser checks are only a convenience.
* CSRF token on every POST; session cookie is `HttpOnly` + `SameSite`; session id renewed at login.
* Role checks on every protected page (`require_role`) **and** ownership checks for teachers (they can open only their own sections, subjects and students).
* Account lock for 5 minutes after 5 wrong passwords; automatic logout after 60 minutes idle.
* `config/`, `includes/` and `database/` contain `.htaccess` files that block direct browser access.

**Before using it with real pupil data:** set `DEBUG_MODE` to `false`, give MySQL's `root` user a password (and update `DB_PASS`), change all default passwords, delete the sample data, and keep regular database backups (phpMyAdmin → Export).

## 8. Troubleshooting

| Problem | Fix |
|---|---|
| **"Cannot connect to the database"** | MySQL is not started in XAMPP, or `config/config.php` has the wrong name/user/password. |
| **Unknown database `cent_sis`** | You have not imported `database/cent_sis.sql` yet (step 2.4). |
| **phpMyAdmin import fails or stops** | Make sure you imported `cent_sis.sql` *before* the sample data. For "file too large" errors, raise `upload_max_filesize` in XAMPP's `php.ini` (files here are small, so this is rare). |
| **Apache will not start (port 80 busy)** | Skype, IIS or another server uses the port. Stop it, or change Apache's port in XAMPP (Config → httpd.conf `Listen 8080`) and open `http://localhost:8080/Cent.test.SIS/`. |
| **MySQL will not start (port 3306 busy)** | Another MySQL service is running. Stop it in Windows Services, or change the port in `my.ini`. |
| **Page not found (404)** | The folder is not inside `htdocs`, or the folder name differs. The address must match the folder name. |
| **Pages look unstyled / no icons** | Folder was moved out of `htdocs`, or the browser cache is old (press Ctrl+F5). |
| **"Your session expired or the form was invalid"** | The page was open for a long time. Go back, refresh, and submit again. |
| **Cannot log in** | Check Caps Lock. After 5 wrong tries the account is locked for 5 minutes. To reset: phpMyAdmin → table `users` → set `failed_attempts` = 0 and `locked_until` = NULL. |
| **Forgot the admin password** | Re-import `cent_sis.sql` (erases data!), or in phpMyAdmin run `UPDATE users SET password_hash = '<new hash>' WHERE username='admin'`. Create a hash with `php -r "echo password_hash('NewPass123', PASSWORD_DEFAULT);"`. |
| **White page / PHP errors** | With `DEBUG_MODE` = true errors are displayed. Check `xampp/apache/logs/error.log`. PHP 8.0+ is required. |
| **Teacher sees no classes** | The teacher must be linked to a login (Teachers → Edit), be the section adviser, or be assigned a subject (Sections → open a section → Subjects & teachers). |

## 9. Notes about GitHub

GitHub Pages (the old `.github/workflows/static.yml`) can only host static files. **PHP and MySQL cannot run there.**
This project must be run on XAMPP or on a PHP + MySQL web host. Do not publish the repository as a public static
site while it contains real data or credentials.
