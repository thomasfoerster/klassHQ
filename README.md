# klassHQ

**Student management for music schools, private tutors, and course providers**

klassHQ is modern management software for teachers and small educational institutions. It makes it easy to manage students, lessons, attendance, and inventory.

## Features

### 📚 Student Management
- Store student details (name, contact information, address)
- Manage legal guardians for underage students
- Searchable student overview

### 📅 Lesson Agreements
- Recurring lessons (weekly, biweekly, monthly)
- Automatic generation of individual lessons
- Flexible scheduling by weekday, time, and duration

### 🗓️ Schedule / Dashboard
- Weekly view of all scheduled lessons
- Navigation between weeks
- Quick access to student details

### ✅ Attendance Tracking
- Status: Present, Excused, Unexcused
- Notes for every lesson
- Attendance history for each student

### 📦 Inventory Management
- Manage items such as instruments and teaching materials
- Loan items to students with start and end dates
- Overview of active loans

### 📝 Waiting List
- Public registration form
- Manage prospective students
- Add prospective students to the student directory with one click

### 🏢 Multi-Tenant
- Each user manages their own company
- Strict data separation between users

### 🌍 Multilingual
- German, English, Czech, and Polish

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Livewire 3, Volt, Blade, Tailwind CSS 3
- **Database:** MySQL 8
- **Auth:** Laravel Breeze

## Installation

### Requirements
- Docker (Desktop or OrbStack)
- Make

### Setup

```bash
# Configure the environment
cp .env.example .env

# Build and start everything, then seed the database with test data
make all
```

PHP, npm/Vite, MySQL, and Mailpit run entirely in Docker, so none of them need to be installed locally.

## Local Development

```bash
make up
```

### Services

| Service | URL |
|---|---|
| App | [http://localhost:8100](http://localhost:8100) |
| Vite Dev Server (HMR) | [http://localhost:5273](http://localhost:5273) |
| Mailpit UI (local emails) | [http://localhost:8125](http://localhost:8125) |
| Mailpit SMTP | localhost:1125 |
| MySQL (Docker) | localhost:3406 |

Ports follow the "default port + 100" scheme (8000→8100, 5173→5273, 1025→1125, 8025→8125, 3306→3406) to avoid conflicts with other local projects.

MySQL data is stored in a Docker volume (`mysql-data`) and persists after `make down`. In addition to `klasshq`, the `klasshq_testing` database is created automatically for tests.

## Useful Commands

```bash
make all         # Build, start, and freshly seed the database (initial setup)
make up          # Start containers
make down        # Stop containers
make fresh       # Reset and reseed the database
make test        # Run tests
make logs        # Follow container logs
make clear-cache # Clear Laravel caches

# Run Artisan commands inside the container
docker compose exec app php artisan <command>

# Regenerate IDE helpers after model changes
docker compose exec app php artisan ide-helper:generate
docker compose exec app php artisan ide-helper:models --nowrite
```

## IDE Setup

This project uses [barryvdh/laravel-ide-helper](https://github.com/barryvdh/laravel-ide-helper) to improve autocompletion in PhpStorm and VS Code.

After cloning the project or changing models:

```bash
php artisan ide-helper:generate          # Generates _ide_helper.php
php artisan ide-helper:models --nowrite  # Generates _ide_helper_models.php
```

The generated files (`_ide_helper.php`, `_ide_helper_models.php`) are listed in `.gitignore` and must be generated locally.

## Documentation

- [Laravel 12.x Docs](https://laravel.com/docs/12.x)
- [Livewire 3 Docs](https://livewire.laravel.com/docs)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)

## License

Proprietary
