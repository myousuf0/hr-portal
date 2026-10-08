# HR Portal — User Manual

A quick guide to each role's day-to-day tasks inside the portal.

---

## 👤 Employee

**Login:** Use the email + temporary password your HR provided. Change it from **My Profile → Change Password** (min 8 chars).

**Dashboard** shows your leave balance, attendance summary, recent leaves, payslips, and announcements.

- **Apply for Leave** (`Leaves → Apply`): pick Sick/Annual/Casual, dates, reason. Working days are auto-calculated (weekends + holidays excluded). Sick leave can include a medical certificate. You can **withdraw** a pending request from **My Leaves**.
- **Attendance** (`Attendance`): press **Check In** at work start; check out at the end of the day. Your daily record and monthly summary are displayed (holidays highlighted).
- **Payslips** (`Payroll`): view your generated payslips.
- **Documents** (`Documents`): upload your own (CNIC, degree, etc.); HR must verify them.
- **Birthdays:** a banner celebrates today's birthdays; the sidebar shows upcoming (next 7 days). Click **Wish** to send a birthday notification.
- **Profile:** update your phone, address, and profile picture.

### Approved/Pending leave statuses
`pending` → `approved` (≤3 days) or `hr_approved` → `boss_pending` → `approved` (>3 days). Rejections notify you in-app and by email.

---

## 🤝 HR Manager

**Dashboard** gives a quick view: pending leaves, employee count, today's birthdays, new joiners (30 days).

- **Employees:** `Add Employee` auto-generates an ID (e.g. `EMP-2026-001`) and temp password (shown once). Edit records, view profile, upload/verify documents. **Offboard** (Resigned/Terminated) deactivates.
- **Leaves** (`Leaves`): review and **Approve/Reject** requests. Requests > 3 days go to Boss after you approve.
- **Attendance** (`Attendance → Overview`): mark attendance for any employee/date, view monthly summaries, export CSV.
- **Payroll:** generate payroll for a month (70/25/5 split from salary), mark as paid.
- **Announcements:** post company/HR announcements (choose target role).
- **Birthdays:** full month calendar.
- **Reports** (`Reports`): employees, leaves, attendance, birthdays, payroll — export CSV/PDF.

---

## 🏢 Boss / CEO

**View + approve access** across the company.

- **Dashboard:** total employees, active staff, pending approvals, paid payroll this month, and a **leave trend chart**.
- **Leaves:** approve/reject requests forwarded by HR (those > 3 days).
- **Reports & Analytics:** view all KPIs and exportable reports.
- **Announcements:** post company-wide announcements.
- **Cannot** create employees — that is HR's job.

---

## 🛡️ Super Admin

**Full system control.**

- **Settings** covers everything:
  - *General/Leave Policy:* company name, currency, working days/hours, lateness threshold, leave quotas, SMTP.
  - *Holidays:* add/remove public holidays (affect leave day calc).
  - *Departments:* add departments.
  - *Staff Accounts:* create **Boss** or **HR** accounts.
  - *Audit Logs:* all system actions.
  - *Backup:* download a full SQL backup (or run the weekly cron).
- **Dashboard** shows usage stats and recent activity logs.
- Cannot be deleted.

---

## ⏰ Cron Jobs (server)

| Task | Time | Purpose |
|---|---|---|
| `cron/birthday_reminder.php` | 09:00 daily | Emails + in-app notifications for today's birthdays |
| `cron/leave_reset.php` | Jan 1 | (Re)initializes yearly leave balances |
| `cron/backup.php` | Sun 02:00 | DB backup, keeps last 14 |

## 🎉 Happy Birthday flow

1. At 09:00 the cron notifies everyone about today's birthdays.
2. On login, everyone sees a **birthday banner** on every page.
3. Each dashboard has an **upcoming birthdays** sidebar widget (next 7 days).
4. Users can send a **"Happy Birthday" wish** which becomes an in-app notification.
5. HR/Boss can open the **monthly birthday calendar**.