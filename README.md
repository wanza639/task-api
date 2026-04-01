# Task Management API (Laravel)

## Overview

This project is a Task Management API built using Laravel and MySQL. It supports creating, managing, and tracking tasks while enforcing strict business rules such as unique constraints, controlled status transitions, and validation.

---

## Features

* Create tasks with validation
* List tasks with sorting and filtering
* Update task status with controlled transitions
* Delete tasks (only when completed)
* Generate daily task reports (bonus feature)

---

## Tech Stack

* Laravel (PHP)
* MySQL
* Eloquent ORM

---

## Setup Instructions

### 1. Install Dependencies

```bash
composer install
```

---

### 2. Configure Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Update database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

---

### 3. Generate Application Key

```bash
php artisan key:generate
```

---

### 4. Run Migrations

```bash
php artisan migrate
```

---

### 5. Start Server

```bash
php artisan serve
```

Base URL:

```
http://127.0.0.1:8000/api
```

---

## API Endpoints

### 1. Create Task

POST `/api/tasks`

```json
{
  "title": "Finish assignment",
  "due_date": "2026-04-05",
  "priority": "high"
}
```

---

### 2. List Tasks

GET `/api/tasks`

Optional filter:

```
/api/tasks?status=pending
```

Sorting:

* Priority: high → medium → low
* Due date: ascending

---

### 3. Update Task Status

PATCH `/api/tasks/{id}/status`

```json
{
  "status": "in_progress"
}
```

Valid transitions:

* pending → in_progress → done

---

### 4. Delete Task

DELETE `/api/tasks/{id}`

Rule:

* Only tasks with status `done` can be deleted

---

### 5. Daily Report (Bonus)

GET `/api/tasks/report?date=YYYY-MM-DD`

Example:

```
/api/tasks/report?date=2026-04-05
```

Response format:

```json
{
  "date": "2026-04-05",
  "summary": {
    "high": {"pending": 0, "in_progress": 1, "done": 0},
    "medium": {"pending": 1, "in_progress": 0, "done": 2},
    "low": {"pending": 0, "in_progress": 0, "done": 1}
  }
}
```

---

## Business Rules Implemented

* Task title must be unique per due date
* Due date cannot be in the past
* Priority must be: low, medium, or high
* Status progression is strictly enforced:

  * pending → in_progress → done
* Tasks can only be deleted when marked as done

---

## Design Decisions

* Used Laravel Eloquent ORM for clean database interaction
* Implemented status transition logic in the model
* Used SQL `FIELD()` for priority-based sorting
* Applied both application-level and database-level validation

---

## How to Test

You can test endpoints using:

* Postman
* Thunder Client (VS Code)

---

## Deployment (Optional)

This project can be deployed using:

* Railway
* Render

---

## Author

Elizabeth Wanza
