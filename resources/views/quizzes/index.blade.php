@extends('layouts.app')

@section('title', 'All Quizzes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">All Quizzes</h2>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Create Quiz
    </a>
</div>

@forelse($quizzes as $quiz)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="card-title mb-1">{{ $quiz->title }}</h5>
                <p class="text-muted small mb-2">{{ $quiz->description ?: 'No description.' }}</p>
                <span class="badge bg-secondary">{{ $quiz->questions_count }} question{{ $quiz->questions_count !== 1 ? 's' : '' }}</span>
            </div>
            <div class="d-flex gap-2 ms-3 flex-shrink-0">
                <a href="{{ route('attempts.show', $quiz) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-play-fill me-1"></i>Start
                </a>
                <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST"
                      onsubmit="return confirm('Delete this quiz and all its data?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-inbox display-4 d-block mb-3"></i>
        No quizzes yet. <a href="{{ route('quizzes.create') }}">Create one!</a>
    </div>
</div>
@endforelse
@endsection
