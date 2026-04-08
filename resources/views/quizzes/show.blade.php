@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3>{{ $quiz->title }}</h3>
                @if($quiz->description)
                    <p class="text-muted">{{ $quiz->description }}</p>
                @endif
                <div class="d-flex gap-3 text-muted small">
                    <span><i class="bi bi-list-ol me-1"></i>{{ $quiz->questions->count() }} questions</span>
                    <span><i class="bi bi-star me-1"></i>{{ $quiz->maxScore() }} total marks</span>
                </div>
            </div>
        </div>

        @if($quiz->questions->isEmpty())
            <div class="alert alert-warning">
                This quiz has no questions yet.
                <a href="{{ route('quizzes.edit', $quiz) }}">Add some questions.</a>
            </div>
        @else
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-play-circle me-2"></i>Ready to Start?</h5>
                </div>
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-4">Click below to begin the quiz. You will be asked to enter your name before answering questions.</p>
                    <a href="{{ route('attempts.show', $quiz) }}" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-play-fill me-2"></i>Start Quiz
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
