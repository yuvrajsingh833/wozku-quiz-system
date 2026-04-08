# Architecture Decision Record

## Overview

This document explains the design decisions behind the Dynamic Quiz System, with particular focus on extensibility, data modelling, and evaluation logic.

---

## Database Design

```
quizzes
  id, title, description, timestamps

questions
  id, quiz_id (FK), type, content (HTML), image, video_url, marks, order, timestamps

options
  id, question_id (FK), text, image, is_correct, order, timestamps

attempts
  id, quiz_id (FK), participant_name, score, max_score, submitted_at, timestamps

answers
  id, attempt_id (FK), question_id (FK), value (JSON), is_correct, marks_awarded, timestamps
```

### Why a single `options` table for all question types?

All five question types were unified under one `options` table rather than separate per-type tables. This avoids combinatorial JOIN complexity and keeps the schema consistent.

- **Binary / Single / Multiple choice** — rows represent selectable options; `is_correct` flags the right ones.
- **Number / Text** — a single row stores the expected answer in the `text` column; `is_correct` is always `true`.

This means adding a new question type that uses selectable options requires **zero schema changes**.

### Why `value JSON` in `answers`?

The submitted answer for each question is stored as a JSON array in `answers.value`. This single column handles:

- A selected option ID for binary/single: `[42]`
- Multiple selected IDs: `[42, 43]`
- A typed number or string: `["7.5"]`

Using JSON avoids nullable columns for each possible answer format and keeps the answers table flat.

---

## Evaluation Strategy Pattern

The core extensibility requirement is: *"avoid hardcoded logic for each type in multiple places"*.

### Structure

```
app/Quiz/Evaluators/
├── QuestionEvaluatorInterface.php   ← contract
├── BinaryEvaluator.php
├── SingleChoiceEvaluator.php
├── MultipleChoiceEvaluator.php
├── NumberEvaluator.php
├── TextEvaluator.php
└── EvaluatorRegistry.php            ← maps type string → evaluator class
```

### How it works

`EvaluatorRegistry::resolve(string $type)` returns the correct evaluator instance for a given question type. The `AttemptController` calls this once per question during submission:

```php
$evaluator = EvaluatorRegistry::resolve($question->type);
$result = $evaluator->evaluate($question, $rawValue);
// $result = ['is_correct' => bool, 'marks_awarded' => int]
```

### Adding a new question type

1. Create `app/Quiz/Evaluators/RatingEvaluator.php` implementing `QuestionEvaluatorInterface`.
2. Add `'rating' => RatingEvaluator::class` to `EvaluatorRegistry::$map`.
3. Add `'rating'` to the type `<select>` in the question editor view.
4. Render the appropriate input in the attempt view using `@elseif($question->type === 'rating')`.

No changes to `AttemptController`, no schema changes, no changes to existing evaluators.

---

## Controller Responsibilities

| Controller | Responsibility |
|---|---|
| `QuizController` | CRUD for quizzes |
| `QuestionController` | Add / update / delete questions + save options |
| `AttemptController` | Render attempt form, process submission, display result |

The controllers are intentionally thin — they delegate evaluation entirely to the evaluator classes.

### `QuestionController::saveOptions`

Options are saved differently by type in one private method:

- `binary` → auto-creates Yes/No options, sets `is_correct` based on the `correct_binary` radio.
- `number` / `text` → creates one option row with the expected answer in `text`.
- `single_choice` / `multiple_choice` → iterates posted `options[text][]`, `options[image][]`, `options[is_correct][]` arrays.

This is the only place option-creation logic lives.

---

## Frontend Approach

**Blade templates + Bootstrap 5 + vanilla JS** — no build step, no npm required.

The question editor uses a small JavaScript snippet (`edit.blade.php`) to dynamically swap the options UI when the question type dropdown changes. This keeps the form usable without a full SPA.

```js
EvaluatorRegistry (JS equivalent):
renderOptions(type, containerId) → injects the right HTML fragment
```

The JS mirrors the PHP registry concept: type → UI template. Adding a new type means adding one entry in each registry.

---

## Extensibility Summary

| Concern | How to extend |
|---|---|
| New question type | Add evaluator class + registry entry + view fragment |
| New storage backend | Change `FILESYSTEM_DISK` in `.env` (Laravel Flysystem) |
| Authentication | Add `auth` middleware to routes; no logic changes needed |
| Partial scoring (future) | Return fractional `marks_awarded` from evaluator |
| API mode | Add `api.php` routes using the same evaluators + controllers |
