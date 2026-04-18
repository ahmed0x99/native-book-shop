# Library Website Backend System

Native PHP + MySQL backend for a department library website, built to work with a lightweight frontend without introducing a full PHP framework.

## Overview

This project provides:

- Public pages for faculty, graduation projects, volunteer applications, and contact requests
- Public JSON endpoints for book search and content feeds
- Session-based admin area for content management
- Approval workflows for volunteer applications and alumni success stories
- PHPMailer integration for contact form email delivery

## Tech Stack

- PHP native
- MySQL / MariaDB
- mysqli
- PHPMailer 
- Session-based authentication

## Default Admin Access

- Password: `admin1234`

This password is currently hardcoded in [admin/login.php](/opt/lampp/htdocs/test/admin/login.php).

## Database Configuration

- Host: `localhost`
- Database: `library_db`
- Username: `root`
- Password: empty

Connection is defined in [includes/db.php](/opt/lampp/htdocs/test/includes/db.php).

## Application Flow

### Diagram

![Application Flow](docs/app-flow-diagram.svg)

The diagram asset is stored in [docs/app-flow-diagram.svg](/opt/lampp/htdocs/test/docs/app-flow-diagram.svg).

### Public Flow

1. Visitors land on [index.php](/opt/lampp/htdocs/test/index.php) and browse featured books, faculty, distinguished projects, and approved stories.
2. Book search requests are sent to [search.php](/opt/lampp/htdocs/test/search.php) with filters and pagination.
3. Faculty browsing starts in [Faculty Members.php](/opt/lampp/htdocs/test/Faculty%20Members.php), then branches to:
   - [faculty_profile.php](/opt/lampp/htdocs/test/faculty_profile.php)
   - [faculty_publications.php](/opt/lampp/htdocs/test/faculty_publications.php)
4. Graduation project browsing starts in [projects.php](/opt/lampp/htdocs/test/projects.php), where users can:
   - choose a batch
   - open [project_details.php](/opt/lampp/htdocs/test/project_details.php)
   - submit a success story
5. Volunteer applications are submitted from [Volunteer.php](/opt/lampp/htdocs/test/Volunteer.php) to [volunteer.php](/opt/lampp/htdocs/test/volunteer.php).
6. Contact requests are submitted through [contact.php](/opt/lampp/htdocs/test/contact.php) and handled by [public/contact.php](/opt/lampp/htdocs/test/public/contact.php), where each message is saved to the database and then sent through PHPMailer.

### Admin Flow

1. Admins authenticate through [admin/login.php](/opt/lampp/htdocs/test/admin/login.php).
2. After login they reach [admin/dashboard.php](/opt/lampp/htdocs/test/admin/dashboard.php).
3. Admins manage books, faculty, publications, projects, and project images through:
   - [admin/books.php](/opt/lampp/htdocs/test/admin/books.php)
   - [admin/faculty.php](/opt/lampp/htdocs/test/admin/faculty.php)
   - [admin/publications.php](/opt/lampp/htdocs/test/admin/publications.php)
   - [admin/projects.php](/opt/lampp/htdocs/test/admin/projects.php)
   - [admin/project_images.php](/opt/lampp/htdocs/test/admin/project_images.php)
4. Admins review and approve or reject public submissions through:
   - [admin/volunteers.php](/opt/lampp/htdocs/test/admin/volunteers.php)
   - [admin/stories.php](/opt/lampp/htdocs/test/admin/stories.php)

### Shared Core Flow

- [includes/db.php](/opt/lampp/htdocs/test/includes/db.php) creates the shared database connection.
- [includes/helpers.php](/opt/lampp/htdocs/test/includes/helpers.php) centralizes sanitizing, JSON responses, redirects, query helpers, faculty/project lookup helpers, and feed helpers.
- [includes/mailer.php](/opt/lampp/htdocs/test/includes/mailer.php) handles outgoing contact emails.
- [includes/config.php](/opt/lampp/htdocs/test/includes/config.php) stores local mail configuration.

## Database Schema

Schema and seed data are provided in [library_db.sql](/opt/lampp/htdocs/test/library_db.sql).

### Tables

#### `books`

- `id`
- `title`
- `author`
- `subject`
- `material_type` enum: `Books`, `Theses`, `Journals`, `Articles`
- `year`
- `description`
- `shelf_number`
- `call_number`
- `image_url`
- `added_at`

#### `volunteer_applications`

- `id`
- `name`
- `email`
- `phone`
- `availability`
- `period_type` enum: `summer vacation`, `specific month`
- `month` nullable
- `hours_per_day`
- `specific_time_slot`
- `message`
- `status` enum: `pending`, `approved`, `rejected`
- `submitted_at`

#### `success_stories`

- `id`
- `name`
- `graduation_year`
- `workplace`
- `contact_info`
- `message`
- `status` enum: `pending`, `approved`, `rejected`
- `submitted_at`

#### `faculty_members`

- `id`
- `name`
- `rank` enum: `Professor Doctor`, `Doctor`, `Professor`, `Teaching Assistant`
- `department`
- `specialization`
- `linkedin_url`
- `career_path`
- `photo_url`
- `display_order`

#### `publications`

- `id`
- `faculty_id`
- `title`
- `journal_name`
- `pages_count`
- `level`
- `publish_year`
- `file_url`

#### `graduation_projects`

- `id`
- `title`
- `category`
- `batch_year`
- `supervisor_id`
- `description`
- `short_description`
- `details`
- `image_url`
- `project_url`
- `report_file_url`
- `is_distinguished`

#### `project_images`

- `id`
- `project_id`
- `image_url`

#### `project_team_members`

- `id`
- `project_id`
- `member_name`

#### `contact_messages`

- `id`
- `sender_name`
- `subject`
- `message`
- `sent_at`

## Seed Data

The SQL file includes sample records for:

- books
- volunteer applications
- success stories
- faculty members
- publications
- graduation projects
- project galleries
- project team members

## Project Structure

```text
/admin
  login.php
  dashboard.php
  books.php
  faculty.php
  publications.php
  projects.php
  project_images.php
  volunteers.php
  stories.php
  common.php
  logout.php

/docs
  app-flow-diagram.svg

/includes
  auth.php
  config.php
  db.php
  helpers.php
  mailer.php

/public
  contact.php
  story_submit.php

Faculty Members.php
Volunteer.php
contact.php
faculty_feed.php
faculty_profile.php
faculty_publications.php
index.php
library_db.sql
project_details.php
projects.php
projects_feed.php
README.md
search.php
services.php
story.php
stories_feed.php
volunteer.php
```

## Core Files

### Shared Includes

- [includes/db.php](/opt/lampp/htdocs/test/includes/db.php)
  Creates and reuses the shared `mysqli` connection.

- [includes/auth.php](/opt/lampp/htdocs/test/includes/auth.php)
  Starts sessions and protects admin pages with `require_admin_auth()`.

- [includes/helpers.php](/opt/lampp/htdocs/test/includes/helpers.php)
  Provides:
  - HTML escaping
  - input sanitizing
  - JSON responses
  - redirect helpers
  - database helper wrappers
  - public feed and detail queries

- [includes/mailer.php](/opt/lampp/htdocs/test/includes/mailer.php)
  Sends contact form emails using PHPMailer with SMTP or local transport.

- [includes/config.php](/opt/lampp/htdocs/test/includes/config.php)
  Holds local mail settings used by the mailer.

### Admin Pages

- [admin/dashboard.php](/opt/lampp/htdocs/test/admin/dashboard.php)
  Shows summary counts across the system.

- [admin/books.php](/opt/lampp/htdocs/test/admin/books.php)
  CRUD for books, including shelf number, call number, and image URL.

- [admin/faculty.php](/opt/lampp/htdocs/test/admin/faculty.php)
  CRUD for faculty members, including rank, specialization, LinkedIn URL, and career path.

- [admin/publications.php](/opt/lampp/htdocs/test/admin/publications.php)
  CRUD for faculty publications.

- [admin/projects.php](/opt/lampp/htdocs/test/admin/projects.php)
  CRUD for graduation projects, including supervisor, details, links, report URL, and team members.

- [admin/project_images.php](/opt/lampp/htdocs/test/admin/project_images.php)
  CRUD for extra project gallery images.

- [admin/volunteers.php](/opt/lampp/htdocs/test/admin/volunteers.php)
  Approves or rejects volunteer applications.

- [admin/stories.php](/opt/lampp/htdocs/test/admin/stories.php)
  Approves or rejects submitted success stories.

### Public Pages and Endpoints

- [search.php](/opt/lampp/htdocs/test/search.php)
  Book search endpoint with filters and pagination.

- [faculty_feed.php](/opt/lampp/htdocs/test/faculty_feed.php)
  JSON feed for faculty.

- [projects_feed.php](/opt/lampp/htdocs/test/projects_feed.php)
  JSON feed for projects by batch or distinguished summary.

- [stories_feed.php](/opt/lampp/htdocs/test/stories_feed.php)
  JSON feed for approved stories.

- [volunteer.php](/opt/lampp/htdocs/test/volunteer.php)
  Handles volunteer application submission.

- [public/story_submit.php](/opt/lampp/htdocs/test/public/story_submit.php)
  Handles public alumni story submission.

- [public/contact.php](/opt/lampp/htdocs/test/public/contact.php)
  Handles contact form display, DB save, and mail sending.

## Setup

### 1. Start Services

Start Apache and MySQL in XAMPP.

### 2. Import the Database

Import [library_db.sql](/opt/lampp/htdocs/test/library_db.sql).

Example:

```bash
/opt/lampp/bin/mysql -u root < /opt/lampp/htdocs/test/library_db.sql
```

### 3. Configure Mail

Edit [includes/config.php](/opt/lampp/htdocs/test/includes/config.php) with your SMTP or Mailtrap credentials.

### 4. Open the Site

Serve the project through Apache/XAMPP and open:

```text
http://localhost/test/
```

### 5. Access the Admin Panel

Open:

```text
http://localhost/test/admin/login.php
```

Then log in using:

```text
admin1234
```

## Authentication Flow

- [admin/login.php](/opt/lampp/htdocs/test/admin/login.php) checks the submitted password
- on success, `$_SESSION['admin_logged_in'] = true`
- protected admin pages call `require_admin_auth()`
- [admin/logout.php](/opt/lampp/htdocs/test/admin/logout.php) clears the session and redirects to login
