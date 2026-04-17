# Library Website Backend System

Native PHP + MySQL backend for a library website, designed to connect to an existing frontend without introducing a framework.

## Overview

This project adds a full backend layer for a library website:

- Public JSON endpoints for search and content feeds
- Volunteer and success story submission handling
- Session-based admin panel
- CRUD management for books, faculty, and graduation projects
- Approval workflows for volunteer applications and success stories

The frontend can keep its existing HTML/CSS/JS structure while consuming backend data from PHP and MySQL.

## Tech Stack

- PHP native
- MySQL
- mysqli
- Session-based authentication

## Default Admin Access

- Password: `admin1234`

This password is currently hardcoded in `admin/login.php`.

## Database Configuration

- Host: `localhost`
- Database: `library_db`
- Username: `root`
- Password: empty

Connection is defined in [includes/db.php](/opt/lampp/htdocs/test/includes/db.php).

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
- `added_at`

#### `volunteer_applications`

- `id`
- `name`
- `email`
- `phone`
- `availability`
- `message`
- `status` enum: `pending`, `approved`, `rejected`
- `submitted_at`

#### `success_stories`

- `id`
- `name`
- `graduation_year`
- `workplace`
- `message`
- `status` enum: `pending`, `approved`, `rejected`
- `submitted_at`

#### `faculty_members`

- `id`
- `name`
- `role`
- `department`
- `photo_url`
- `display_order`

#### `graduation_projects`

- `id`
- `title`
- `category`
- `batch_year`
- `description`
- `image_url`
- `is_distinguished`

## Seed Data

The SQL file includes realistic sample records for all managed tables:

- 10 books
- 4 volunteer applications
- 5 success stories
- 6 faculty members
- 8 graduation projects

## Project Structure

```text
/admin
  login.php
  dashboard.php
  books.php
  volunteers.php
  stories.php
  faculty.php
  projects.php
  logout.php

/includes
  db.php
  auth.php
  helpers.php

library_db.sql
search.php
volunteer.php
story.php
stories_feed.php
faculty_feed.php
projects_feed.php
README.md
```

## Core Files

### Shared Includes

- [includes/db.php](/opt/lampp/htdocs/test/includes/db.php)
  Creates and returns the shared `mysqli` connection.

- [includes/auth.php](/opt/lampp/htdocs/test/includes/auth.php)
  Starts the session and protects admin routes with `require_admin_auth()`.

- [includes/helpers.php](/opt/lampp/htdocs/test/includes/helpers.php)
  Provides:
  - HTML escaping
  - input sanitization
  - JSON response helper
  - redirect helper
  - shared query functions for books, faculty, projects, and stories

### Admin Pages

- [admin/login.php](/opt/lampp/htdocs/test/admin/login.php)
  Authenticates admins using the hardcoded password.

- [admin/dashboard.php](/opt/lampp/htdocs/test/admin/dashboard.php)
  Displays summary counts:
  - total books
  - pending volunteers
  - pending stories
  - faculty members
  - projects

- [admin/books.php](/opt/lampp/htdocs/test/admin/books.php)
  Full CRUD for books.

- [admin/volunteers.php](/opt/lampp/htdocs/test/admin/volunteers.php)
  Lists all volunteer applications and allows approve/reject actions.

- [admin/stories.php](/opt/lampp/htdocs/test/admin/stories.php)
  Lists all success stories and allows approve/reject actions.

- [admin/faculty.php](/opt/lampp/htdocs/test/admin/faculty.php)
  Full CRUD for faculty members.

- [admin/projects.php](/opt/lampp/htdocs/test/admin/projects.php)
  Full CRUD for graduation projects, including batch-year filtering and distinguished flag management.

- [admin/common.php](/opt/lampp/htdocs/test/admin/common.php)
  Shared admin layout, sidebar, and flash messages.

### Public Endpoints

- [search.php](/opt/lampp/htdocs/test/search.php)
  Book search endpoint with filters and pagination.

- [volunteer.php](/opt/lampp/htdocs/test/volunteer.php)
  Accepts public volunteer form submissions.

- [story.php](/opt/lampp/htdocs/test/story.php)
  Accepts public success story submissions.

- [stories_feed.php](/opt/lampp/htdocs/test/stories_feed.php)
  Returns approved stories only.

- [faculty_feed.php](/opt/lampp/htdocs/test/faculty_feed.php)
  Returns faculty list ordered by `display_order`.

- [projects_feed.php](/opt/lampp/htdocs/test/projects_feed.php)
  Returns:
  - projects by `batch_year`, or
  - batch summary plus distinguished projects

## Setup

### 1. Start Services

Start Apache and MySQL in XAMPP.

### 2. Import the Database

Import [library_db.sql](/opt/lampp/htdocs/test/library_db.sql).

Example:

```bash
/opt/lampp/bin/mysql -u root < /opt/lampp/htdocs/test/library_db.sql
```

### 3. Open the Site

Serve the project through your local Apache/XAMPP setup.

### 4. Access the Admin Panel

Open:

```text
/admin/login.php
```

Then log in using:

```text
admin1234
```

## Authentication Flow

- `admin/login.php` checks the submitted password
- on success, `$_SESSION['admin_logged_in'] = true`
- protected admin pages call `require_admin_auth()`
- `admin/logout.php` clears the session and redirects to login

## Public API Documentation

### `GET /search.php`

Search books with optional filters and pagination.

#### Query Parameters

- `keyword`
- `material_type`
- `year`
- `author`
- `subject`
- `page`
- `per_page`

#### Example

```text
/search.php?keyword=archive&material_type=Books&page=1&per_page=6
```

#### Response

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Foundations of Library Science",
      "author": "Dr. Salma Naguib",
      "subject": "Library Science",
      "material_type": "Books",
      "year": 2024,
      "description": "A practical introduction...",
      "added_at": "2026-02-10 10:00:00"
    }
  ],
  "pagination": {
    "page": 1,
    "per_page": 6,
    "total": 1,
    "total_pages": 1
  }
}
```

### `POST /volunteer.php`

Creates a volunteer application with `status = pending`.

#### POST Fields

- `name`
- `email`
- `phone`
- `availability`
- `message`

#### Response

```json
{
  "success": true,
  "message": "Volunteer application submitted successfully.",
  "id": 5
}
```

### `POST /story.php`

Creates a success story submission with `status = pending`.

#### POST Fields

- `name`
- `graduation_year`
- `workplace`
- `message`

#### Response

```json
{
  "success": true,
  "message": "Success story submitted for review.",
  "id": 6
}
```

### `GET /stories_feed.php`

Returns approved stories only.

#### Optional Query Parameters

- `limit`

#### Response

```json
{
  "success": true,
  "data": []
}
```

### `GET /faculty_feed.php`

Returns faculty members ordered by `display_order`.

#### Optional Query Parameters

- `limit`

### `GET /projects_feed.php`

Returns either:

- projects for a specific batch year, or
- overall batch summary with distinguished projects

#### Query Parameters

- `batch_year` optional

#### Example

```text
/projects_feed.php?batch_year=2026
```

## Admin Features

### Dashboard

- total books
- pending volunteer applications
- pending story submissions
- faculty member count
- graduation project count

### Books Management

- create book
- edit book
- delete book

### Volunteer Management

- list all applications
- approve application
- reject application

### Success Story Management

- list all submissions
- approve story
- reject story

### Faculty Management

- create faculty member
- edit faculty member
- delete faculty member
- control display order

### Graduation Project Management

- create project
- edit project
- delete project
- filter by batch year
- mark/unmark distinguished projects

## Business Rules

- All volunteer submissions are inserted with `pending` status
- All success story submissions are inserted with `pending` status
- Public success story output shows only `approved` rows
- Faculty is sorted by `display_order`, then `id`
- Projects can be grouped dynamically by `batch_year`
- Distinguished projects are identified by `is_distinguished = 1`

## Security Notes

- All database queries use `mysqli` prepared statements
- Public form input is sanitized before insert
- Admin pages are protected by a session guard
- HTML output is escaped before rendering

## Current Public Integration

The following public pages have been connected to backend-managed data:

- [index.php](/opt/lampp/htdocs/test/index.php)
- [Volunteer.php](/opt/lampp/htdocs/test/Volunteer.php)
- [Faculty Members.php](/opt/lampp/htdocs/test/Faculty%20Members.php)
- [projects.php](/opt/lampp/htdocs/test/projects.php)

Other static pages can be connected later if needed without changing the backend structure.

## Development Notes

- The project uses simple native PHP files rather than a framework
- The admin UI is intentionally lightweight
- The current password approach is suitable for a local/student project, not production

## Recommended Production Improvements

- move admin credentials into the database
- store hashed passwords with `password_hash()`
- add CSRF protection for admin forms
- add server-side validation rules per field
- add file upload support for faculty/project images if required
- add audit logging for admin actions
- add contact form persistence if the site needs it
