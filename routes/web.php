<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('quizzes.index'));

// Quiz CRUD
Route::resource('quizzes', QuizController::class);

// Questions (nested under quiz for store; standalone for update/delete)
Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

// Attempts
Route::get('/quizzes/{quiz}/attempt', [AttemptController::class, 'show'])->name('attempts.show');
Route::post('/quizzes/{quiz}/attempt', [AttemptController::class, 'store'])->name('attempts.store');
Route::get('/attempts/{attempt}/result', [AttemptController::class, 'result'])->name('attempts.result');
