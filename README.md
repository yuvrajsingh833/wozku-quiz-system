# Dynamic Quiz System

A flexible Laravel-based quiz platform supporting multiple question types, media attachments, and automatic scoring.

## Requirements

- PHP 8.1+
- Composer
- SQLite (default) or MySQL

## Setup Instructions

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

The default `.env` uses **SQLite** (`database/database.sqlite`). Create the file:

```bash
touch database/database.sqlite
```

To use MySQL instead, update `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=secret
```

### 3. Run migrations

```bash
php artisan migrate
```

### 4. Create the storage symlink (for uploaded images)

```bash
php artisan storage:link
```

### 5. Start the development server

```bash
php artisan serve
```

Visit **http://localhost:8000** in your browser.

---

## Features

### Quiz Management
- Create, edit, and delete quizzes with title and description.
- Add unlimited questions; each question has a configurable mark value.

### Question Types

| Type | Input | Correct Answer Storage |
|---|---|---|
| Binary | Radio (Yes / No) | Option marked `is_correct` |
| Single Choice | Radio buttons | Option marked `is_correct` |
| Multiple Choice | Checkboxes | All options marked `is_correct` |
| Number Input | Number field | First option `text` column |
| Text Input | Text field | First option `text` column (case-insensitive) |

### Question Editor
- Rich HTML content (paste formatted text or raw HTML).
- Optional image upload stored locally via `storage/public`.
- Optional video URL — YouTube IDs are auto-embedded.

### Option Builder
- Options support text, image, or both.
- Dynamically add/remove options in the browser.

### Quiz Attempt
- Any user starts a quiz by entering their name (no auth required).
- All five question types render appropriately.
- On submit, the server evaluates all answers via the Strategy pattern.

### Results Page
- Score with percentage and colour-coded progress bar.
- Per-question breakdown: your answer vs. correct answer.

---

## Timeline Estimate

**Estimated: 2 working days (~14 hours)**

| Phase | Work | Time |
|---|---|---|
| Planning & DB design | Schema, relationships, extensibility decisions | 2 h |
| Core backend | Migrations, models, evaluators, controllers | 4 h |
| Frontend (Blade) | All views, dynamic JS option builder | 4 h |
| Documentation | README, ARCHITECTURE, AI_USAGE | 2 h |
| Testing & polish | Manual QA of all five question types | 2 h |

The estimate is based on the five question types with media support, a clean evaluation pipeline (Strategy pattern), and three required documentation files. The biggest risk is the dynamic question editor UI, which accounts for most of the frontend time.
