@extends('layouts.app')

@section('title', 'Quiz Result')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Score card --}}
        <div class="card mb-4 text-center">
            <div class="card-body py-5">
                <h2 class="mb-1">{{ $attempt->quiz->title }}</h2>
                <p class="text-muted mb-4">Result for <strong>{{ $attempt->participant_name }}</strong></p>

                @php
                    $pct = $attempt->percentage();
                    $color = $pct >= 80 ? 'success' : ($pct >= 50 ? 'warning' : 'danger');
                @endphp

                <div class="display-1 fw-bold text-{{ $color }} mb-2">
                    {{ $attempt->score }}<span class="fs-2 text-muted">/{{ $attempt->max_score }}</span>
                </div>
                <div class="fs-4 text-{{ $color }}">{{ $pct }}%</div>

                <div class="progress mt-4" style="height: 12px;">
                    <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                </div>

                <div class="mt-3 text-muted small">
                    @if($pct >= 80) Excellent! Outstanding performance.
                    @elseif($pct >= 50) Good effort! Keep practising.
                    @else Don't give up! Review the material and try again.
                    @endif
                </div>
            </div>
        </div>

        {{-- Detailed breakdown --}}
        <h5 class="mb-3">Answer Breakdown</h5>

        @foreach($attempt->answers as $index => $answer)
        @php $question = $answer->question; @endphp
        <div class="card mb-3 border-start border-4 border-{{ $answer->is_correct ? 'success' : 'danger' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-muted">Q{{ $index + 1 }}.</span>
                        <span class="badge bg-primary badge-type">{{ str_replace('_', ' ', $question->type) }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($answer->is_correct)
                            <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Correct</span>
                            <span class="badge bg-secondary">+{{ $answer->marks_awarded }} mark{{ $answer->marks_awarded !== 1 ? 's' : '' }}</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i>Incorrect</span>
                            <span class="badge bg-secondary">0 / {{ $question->marks }}</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">{!! $question->content !!}</div>

                @if($question->image)
                    <img src="{{ Storage::url($question->image) }}" class="img-thumbnail mb-2" style="max-height:100px">
                @endif

                {{-- Show what was answered vs what was correct --}}
                @if(in_array($question->type, ['binary', 'single_choice', 'multiple_choice']))
                    @php
                        $submittedIds = array_map('intval', (array)($answer->value ?? []));
                    @endphp
                    <div class="mt-2">
                        @foreach($question->options as $opt)
                        @php
                            $wasSelected = in_array($opt->id, $submittedIds);
                        @endphp
                        <div class="option-row d-flex align-items-center gap-2
                            {{ $opt->is_correct ? 'border border-success' : '' }}
                            {{ $wasSelected && !$opt->is_correct ? 'border border-danger' : '' }}">
                            @if($opt->image)
                                <img src="{{ Storage::url($opt->image) }}"
                                     style="height:28px;width:28px;object-fit:cover;border-radius:4px">
                            @endif
                            <span class="small">{{ $opt->text ?: '(image)' }}</span>
                            @if($wasSelected && $opt->is_correct)
                                <span class="ms-auto badge bg-success">Your answer ✓</span>
                            @elseif($wasSelected && !$opt->is_correct)
                                <span class="ms-auto badge bg-danger">Your answer ✗</span>
                            @elseif($opt->is_correct)
                                <span class="ms-auto badge bg-success">Correct answer</span>
                            @endif
                        </div>
                        @endforeach
                    </div>

                @elseif(in_array($question->type, ['number', 'text']))
                    @php
                        $submittedVal = ($answer->value[0] ?? '');
                        $correctVal = optional($question->options->first())->text;
                    @endphp
                    <div class="row g-2 mt-1">
                        <div class="col-sm-6">
                            <div class="p-2 rounded bg-light small">
                                <span class="text-muted d-block">Your answer:</span>
                                <strong class="text-{{ $answer->is_correct ? 'success' : 'danger' }}">
                                    {{ $submittedVal !== '' ? $submittedVal : '(no answer)' }}
                                </strong>
                            </div>
                        </div>
                        @if(!$answer->is_correct)
                        <div class="col-sm-6">
                            <div class="p-2 rounded bg-light small">
                                <span class="text-muted d-block">Correct answer:</span>
                                <strong class="text-success">{{ $correctVal }}</strong>
                            </div>
                        </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        @endforeach

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('quizzes.show', $attempt->quiz) }}" class="btn btn-primary">
                <i class="bi bi-arrow-repeat me-1"></i>Try Again
            </a>
            <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-house me-1"></i>All Quizzes
            </a>
        </div>
    </div>
</div>
@endsection
