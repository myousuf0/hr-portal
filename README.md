# HR PORTAL — Employee Lifecycle & Leave Management System

A complete, enterprise-grade **Human Resource Management System** built with **Core PHP (8+)**, PDO, and a clean MVC-style architecture. Fully responsive, role-based (RBAC), and ready for real-world HR operations.

## ✨ Features

| Module | Highlights |
|---|---|
| 🔐 **Auth** | bcrypt hashing, sessions, remember-me, forgot/reset password, CSRF, brute-force lockout, secure headers |
| 👥 **RBAC** | Super Admin, Boss, HR, Employee with role-based dashboards & menus |
| 👤 **Employees** | Onboard (auto ID + credentials), edit, offboard, search/filter, CSV export, documents |
| 🌴 **Leaves** | 30 days (10 Sick + 10 Annual + 10 Casual), weekend/holiday-aware day calc, approval chain Employee → HR → Boss (>3 days), balance tracking, withdrawal |
| 📅 **Attendance** | Check-in/out, late detection, monthly summary, HR mark, holiday-aware calendar |
| 🎂 **Birthdays** | Today popup/banner, upcoming widget, month calendar, "wish" notifications, 9 AM cron emails |
| 💰 **Payroll** | Generate from salary (70/25/5 split), payslip view, mark-paid, PDF via mPDF |
| 📢 **Announcements** | HR/Boss/Super Admin post, target roles, attachments |
| 🔔 **Notifications** | In-app bell with AJAX polling, unread badge, email notifications |
| 📁 **Documents** | Employee/HR upload, HR verification, safe downloads |
| 📈 **Reports** | Employees, Leaves, Attendance, Birthdays, Payroll — CSV/PDF export |
| ⚙️ **Settings** | Company info, leave quotas, holidays, departments, staff accounts, audit logs, DB backup |
| 🔌 **API** | Lightweight RESTful layer (Bearer token) for future mobile apps |

## 📁 Folder Structure

```
hr-portal/
├── api/            # RESTful API entry point
├── config/         # database.php, constants.php
├── controllers/    # Auth, Employee, Leave, Attendance, Birthday, Report, Payroll, ...
├── Core/           # Router, Session, Csrf, View, BaseController, Config
├── Helpers/        # Mail, Exporter, Calendar
├── Middleware/     # RoleMiddleware (RBAC)
├── Models/         # User, Employee, Leave, Attendance, Birthday, ...
├── views/          # per-role templates
├── public/         # index.php, css, js, config_check.php (upload root)
├── public/uploads/ # documents, profiles, payslips, backups (PHP blocked)
├── cron/           # birthday_reminder, leave_reset, backup
├── database/       # hr_portal.sql, seed_data.sql, seed.php
├── docs/           # user manual, Postman collection
├── .env            # environment secrets (do NOT commit)
└── .htaccess
```

## 🚀 Installation (Local / XAMPP / WAMP / Laragon)

1. **Copy the project** into your web root (e.g. `htdocs/hr-portal`).
2. **Create the database** and import schema + static seed:
   ```bash
   mysql -u root -p -e "CREATE DATABASE hr_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p hr_portal < database/hr_portal.sql
   mysql -u root -p hr_portal < database/seed_data.sql
   ```
   (or import via phpMyAdmin)
3. **Configure `.env`** (copy from `.env.example`): set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL`.
4. **Seed demo data** (Super Admin, Boss, HR, 20 employees with birthdays & bcrypt hashes):
   ```bash
   php database/seed.php
   ```
5. **Permissions**: ensure `uploads/` is writable.
6. **Visit** `http://localhost/hr-portal/public/` (or set docroot to `/public`).

## 🔑 Demo Credentials

| Role | Email | Password |
|---|---|---|
| Super Admin | `superadmin@hrportal.com` | `Admin@123` |
| Boss / CEO | `boss@hrportal.com` | `Boss@123` |
| HR Manager | `hr@hrportal.com` | `Hr@123` |
| Employee | `employee1@hrportal.com` … | `Emp@123` |
## 🔌 API (for mobile apps)

Base URL: `{APP_URL}/api/index.php` · Auth: `Authorization: Bearer <token>`

> The "remember me" token from a login doubles as your API token. Or set `users.remember_token` to a token you generate with `bin2hex(random_bytes(32))`.

| Endpoint | Method | Description |
|---|---|---|
| `me` | GET | Current user |
| `birthdays` | GET | Today's birthdays |
| `leaves` | GET | My leaves |
| `leaves` | POST | Apply leave `{type,from,to,reason}` |
| `balance` | GET | My leave balance |
| `attendance` | GET | My monthly attendance |
| `attendance/checkin` | POST | Check in |
| `announcements` | GET | Visible announcements |
| `notifications` | GET | My notifications |

See `docs/HR-Portal.postman_collection.json` for a ready-to-import collection.

## 🛡️ Security

- PDO prepared statements everywhere (SQLi-safe)
- `htmlspecialchars` output escaping (XSS)
- CSRF tokens on all state-changing forms
- bcrypt password hashing
- Session regeneration + HTTP-only/Secure cookies
- Login attempt limiting (lockout)
- Security headers (CSP, X-Frame-Options, nosniff, HSTS)
- Upload validation (type + size) & uploads folder disables PHP execution
- Activity logging for audit

## 📄 Deployment (cPanel)

1. Upload files to `public_html`, ensure `public/` is the web root (config/controllers must NOT be web-accessible).
2. Create DB + user in cPanel MySQL, import SQL, configure `.env`.
3. Run `php database/seed.php` via terminal or Scripts.
4. Set up cron jobs for the scripts above.
5. Set permissions: `uploads/` = 755.

## 🧪 Extending

- Controllers in `controllers/`, models in `models/`; routes are auto-derived by `Core/Router` (segment → Controller method), with shortcut aliases in the router map.
- Views use Bootstrap 5, DataTables, Chart.js, SweetAlert2, FullCalendar (CDN).
- Structured for growth: add a migration runner, PHPUnit tests, and swap the built-in email/PDF helpers for PHPMailer/mPDF as your stack grows.

## ⏰ Cron Jobs

```
# Daily 09:00 — birthday reminders (email + in-app)
0 9 * * * php /absolute/path/hr-portal/cron/birthday_reminder.php
# Jan 1 00:05 — reset/initialize leave balances
5 0 1 1 * php /absolute/path/hr-portal/cron/leave_reset.php
# Weekly Sun 02:00 — database backup (keeps last 14)
0 2 * * 0 php /absolute/path/hr-portal/cron/backup.php
```