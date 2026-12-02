# JobCode — PHP + MySQL Career Platform

"Find a job. Build skills. Get noticed."  
A fully database-driven PHP application (MySQLi prepared statements, 12 related MySQL tables).

## Quick start (XAMPP)

1. Copy the `JobCode` folder anywhere inside `C:\xampp\htdocs\`
   (e.g. `htdocs\JobCode_Upgraded_App\JobCode`). The site URL is detected automatically.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/<your-folder>/JobCode/install/` and click **Create database & import data**
   (or import `database.sql` in phpMyAdmin).
4. Open `http://localhost/<your-folder>/JobCode/`.

If MySQL uses a password or a different port (e.g. 3307), edit `config/database.php`.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Job seeker | rohit@jobcode.com | seeker123 |
| Employer | hr@technova.com | employer123 |
| Admin | admin@jobcode.com | admin123 |

## Features (all stored in MySQL)

**Job seeker** — register/login (hashed passwords), dashboard with live stats and skill-based job
recommendations, profile + resume upload (PDF/DOC/DOCX, 5 MB, private download), change password,
job search (keyword, location, type, salary, date, sort, pagination), job details, apply with cover note,
save/bookmark jobs, application tracker with status filter and withdraw, company reviews (star rating,
one per company), events (join/leave, filters, leaderboard), coding practice (language choice, basic
automatic check, attempts, full submission history), Career Toolkit checklist saved per user.

**Employer** — dashboard (active jobs, applications, shortlisted, rating), post/edit/close/reopen/delete
jobs, applicants per job with skill-match %, coding + event activity, resume view and status updates
(Applied → Under Review → Shortlisted → Interview → Hired/Rejected), candidate discovery with filters,
company profile editing.

**Admin** — platform overview (SQL COUNT/GROUP BY reports), manage users (role change, delete),
moderate jobs, create/close events and record leaderboard scores, add coding problems.

**Security** — prepared statements everywhere, password_hash/password_verify, CSRF token on every
POST form, role-based access control, htmlspecialchars output escaping, session regeneration on login,
private resume folder.

## Database tables

users, profiles, companies, jobs, applications, saved_jobs, reviews, events, event_participants,
coding_problems, coding_submissions, career_checklist.

## Notes

The coding page does not execute code on the server; it records submissions and performs a basic
keyword/length check. A production version would need a sandboxed judge service, email verification
and password reset.
