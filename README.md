# Hireflix Clone - One-Way Video Interview Platform

Laravel-based one-way video interview app with roles, invitations, public interviews, guest submissions, and review workflow.

## Features

- **Custom authentication**: Register/Login with roles: Admin, Reviewer, Candidate
- **Role-based dashboards** and policies
- **Interview management**: title, description, is_active, expiry, questions with time limits
- **Public interviews**: mark interview as public for guest access
- **Guest submissions**: non-auth users provide name/email and submit
- **Invitations via email**: unique token links, expiry, accept/cancel/resend
- **Recording/upload**: HTML5 getUserMedia + upload to `public` disk
- **Reviews**: reviewers score (1-10) and comment, set submission status
- **Storage link**: serve videos from `public/storage`

## Tech Stack

- PHP 8.2+, Laravel 12, Composer
- MySQL
- Blade, Bootstrap 5, Font Awesome
- Mail via Laravel mailers

## Quick Start (Windows friendly)

1) Clone and install
```bash
git clone <repository-url>
cd hireflix-clone
composer install
```

2) Environment (.env)
- Duplicate `.env.example` → `.env`
- Set database (MySQL example):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hireflix
DB_USERNAME=root
DB_PASSWORD=   # your password
```
- Mail (dev safe defaults):
```
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="Laravel"
```

3) App key and migrations
```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

4) Serve
```bash
php artisan serve
```
Open `http://127.0.0.1:8000`.

## Seeding and Test Users

Populate the database with sample data (users, interviews, questions):

```bash
php artisan db:seed
# or re-create schema and seed fresh
php artisan migrate:fresh --seed
```

Default test users (created by seeder):

- Admin:    admin@example.com / password
- Reviewer: reviewer@example.com / password
- Candidate: candidate@example.com / password

## Roles and Access

- **Admin/Reviewer**: create/edit interviews, send invitations, view all submissions, review
- **Candidate**: see available interviews, take interviews, view own submissions
- **Guests**: can take interviews marked public by providing name/email

## Core Flows

### Interviews
- Admin/Reviewer: `Interviews → Create` → set title/description, active state, optional expiry, questions, and `is_public` when needed.

### Invitations
- From an interview page: `Send Invitation` to candidate email (optionally name), set expiry days.
- Candidate receives email with token link: `GET /invitations/accept/{token}`.

### Taking Interviews
- Auth candidates: `Interviews → Available` → Start.
- Guests (public interviews): `Take Interview` → provide name/email → record and submit.
- Recording: in-browser capture; uploads per question to `public/submissions`.

### Submissions
- Saved with: interview_id, question_id, candidate_id OR candidate_name/email, video_path, duration, status.
- Candidates: `My Submissions`.
- Admin/Reviewer: `Submissions` listing.

### Reviews
- Admin/Reviewer: open a submission → `Review` → score/comment → save.
- Submission status switches to `reviewed` when at least one review exists.

## Important Routes (high level)

- Auth: `GET /login`, `POST /login`, `POST /logout`, `GET /register`, `POST /register`
- Home: `GET /`
- Interviews (auth for manage): `Route::resource('interviews', ...)`
- Available interviews: `GET /interviews/available` (placed before resource route to avoid conflicts)
- Take interview (auth): `GET /interviews/{interview}/take`
- Invitations: `GET /invitations/accept/{token}` (public), plus manage routes under auth
- Guest submissions (public interviews):
  - `GET /interviews/{interview}/submit`
  - `POST /interviews/{interview}/submit`
  - `GET /submissions/{submission}/success`
- Submissions (auth): `Route::resource('submissions', ...)`, `GET /my-submissions`
- Reviews (auth, custom):
  - `GET /submissions/{submission}/review` → create form
  - `POST /submissions/{submission}/review` → store review

## Database Schema (key tables)

- users: name, email, password, role [admin|reviewer|candidate]
- interviews: title, description, created_by, is_active, is_public, expires_at
- questions: interview_id, question_text, time_limit
- submissions: interview_id, question_id, candidate_id (nullable), candidate_name/email (nullable), video_path, duration, status
- reviews: submission_id, reviewer_id, score, comments
- invitations: interview_id, candidate_email, candidate_name, token, sent_by, expires_at, status

## Configuration Notes

- Storage: videos are currently stored locally in `storage/app/public/submissions` (served via `php artisan storage:link` → `/storage`). For production, prefer using S3 (set `FILESYSTEM_DISK=s3`).
- Mail: default `log` mailer writes emails to `storage/logs/laravel.log`. Switch to Mailtrap/SMTP for testing if desired.
- Time/Expiry: Carbon used for invitation and interview expiry logic.

## Development Notes

- Policies cover Interviews, Submissions, Reviews, Invitations.
- Controllers implement CRUD and custom flows for guest submissions and invitations.
- Blade views include dashboards, interview flows, submissions, reviews, and invitation states.

## License

MIT
