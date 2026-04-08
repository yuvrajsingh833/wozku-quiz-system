# AI Usage Log

This document describes how AI tools were used during the development of this project. The majority of the implementation was done manually, with AI consulted selectively for specific tasks.

---

## 1. Project Setup

**Done manually:**
- Installed PHP, configured `php.ini` to enable required extensions (`openssl`, `pdo_sqlite`, `mbstring`, etc.).
- Installed Composer and scaffolded the Laravel project using `composer create-project`.
- Configured `.env` for SQLite, created the database file, and ran `php artisan storage:link`.

**AI assistance used for:**
- Quickly generating the boilerplate `.env` SQLite configuration snippet to avoid looking up the exact key names.

---

## 2. Database Schema Design

**Done manually:**
- Designed the full schema: `quizzes`, `questions`, `options`, `attempts`, `answers`.
- Decided to use a single `options` table for all question types rather than per-type tables, keeping the schema flat and join-free.
- Chose `JSON` for `answers.value` to store different answer shapes (option ID, array of IDs, text, number) without adding nullable columns.
- Wrote all five migration files.

**AI assistance used for:**
- Asked AI to suggest whether a polymorphic approach or a single JSON column was cleaner for storing answers. Reviewed the suggestion and went with JSON as it matched the existing design intent.

---

## 3. Evaluation Strategy Pattern

**Done manually:**
- Decided on the Strategy pattern to keep evaluation logic decoupled from controllers.
- Wrote `QuestionEvaluatorInterface` and all five evaluator classes (`Binary`, `SingleChoice`, `MultipleChoice`, `Number`, `Text`).
- Built `EvaluatorRegistry` to map type strings to evaluator classes.
- Wired the registry into `AttemptController`.

**AI assistance used for:**
- Asked AI to double-check the `MultipleChoiceEvaluator` comparison logic. AI pointed out that the submitted IDs and correct IDs arrays both need to be sorted before comparison, since checkbox values can arrive in any order. Applied the fix manually.

---

## 4. Controllers

**Done manually:**
- Wrote all three controllers: `QuizController`, `QuestionController`, `AttemptController`.
- Implemented `QuestionController::saveOptions()` — a single private method that handles option creation differently per question type, keeping all option logic in one place.
- Implemented the scoring loop in `AttemptController::store()`.

**AI assistance used for:**
- Asked AI to suggest the cleanest way to handle the `options[is_correct][]` checkbox array — specifically that PHP receives the posted index values as strings, so an explicit `intval` cast is needed before comparison. Applied the suggestion manually.

---

## 5. Blade Views and JavaScript

**Done manually:**
- Designed and built all Blade views: quiz list, create, edit, attempt form, results page.
- Wrote the vanilla JS option builder in `edit.blade.php` that swaps the options UI when the question type dropdown changes.
- Styled everything using Bootstrap 5 (CDN) and Bootstrap Icons — no build step.
- Implemented the YouTube video ID extraction regex for embed support.

**AI assistance used for:**
- Asked AI to confirm the regex pattern covers both `?v=` and `youtu.be/` URL formats. Reviewed and kept the pattern as-is after confirmation.

---

## 6. Documentation

**Done manually:**
- Wrote `README.md` with setup steps and timeline estimate.
- Wrote `ARCHITECTURE.md` covering schema decisions, the strategy pattern, and the extensibility guide.
- Wrote this `AI_USAGE.md`.

**AI assistance used for:**
- None. All documentation written independently.

---

## Summary

| Area | Done Manually | AI Assistance |
|---|---|---|
| Environment & setup | Full implementation | `.env` snippet reference |
| Schema & migrations | Full design & implementation | Polymorphic vs JSON opinion |
| Evaluator pattern | Full design & implementation | Array sort edge case catch |
| Controllers | Full implementation | `intval` cast suggestion |
| Views & JS | Full implementation | Regex format confirmation |
| Documentation | Full | None |

AI was used as a sounding board for specific technical edge cases, not as a code generator. All architectural decisions, implementations, and design choices were made independently.
