@extends('layouts.app')

@section('title', 'Take Quiz: ' . $quiz->title)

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

        <form action="{{ route('attempts.store', $quiz) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-3">
                <div class="card-body">
                    <label class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                    <input type="text" name="participant_name"
                           class="form-control @error('participant_name') is-invalid @enderror"
                           value="{{ old('participant_name') }}" placeholder="Enter your name">
                    @error('participant_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @foreach($quiz->questions as $index => $question)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="fw-bold text-muted">Q{{ $index + 1 }}.</span>
                        <span class="badge bg-primary badge-type">{{ str_replace('_', ' ', $question->type) }}</span>
                        <span class="badge bg-secondary ms-auto">{{ $question->marks }} mark{{ $question->marks !== 1 ? 's' : '' }}</span>
                    </div>

                    <div class="mb-3">{!! $question->content !!}</div>

                    @if($question->image)
                        <img src="{{ Storage::url($question->image) }}"
                             class="img-fluid rounded mb-3" style="max-height:250px">
                    @endif

                    @if($question->video_url)
                        @php
                            preg_match('/(?:v=|youtu\.be\/)([^&\s]+)/', $question->video_url, $matches);
                            $videoId = $matches[1] ?? null;
                        @endphp
                        @if($videoId)
                            <div class="ratio ratio-16x9 mb-3" style="max-width:480px">
                                <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                        allowfullscreen></iframe>
                            </div>
                        @else
                            <a href="{{ $question->video_url }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-3">
                                <i class="bi bi-play-circle me-1"></i>Watch Video
                            </a>
                        @endif
                    @endif

                    {{-- Render answer input based on type --}}
                    @if($question->type === 'binary')
                        @foreach($question->options as $opt)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio"
                                   name="answers[{{ $question->id }}]"
                                   id="opt_{{ $opt->id }}" value="{{ $opt->id }}">
                            <label class="form-check-label" for="opt_{{ $opt->id }}">
                                {{ $opt->text }}
                            </label>
                        </div>
                        @endforeach

                    @elseif($question->type === 'single_choice')
                        @foreach($question->options as $opt)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio"
                                   name="answers[{{ $question->id }}]"
                                   id="opt_{{ $opt->id }}" value="{{ $opt->id }}">
                            <label class="form-check-label d-flex align-items-center gap-2" for="opt_{{ $opt->id }}">
                                @if($opt->image)
                                    <img src="{{ Storage::url($opt->image) }}"
                                         style="height:40px;width:40px;object-fit:cover;border-radius:4px">
                                @endif
                                {{ $opt->text }}
                            </label>
                        </div>
                        @endforeach

                    @elseif($question->type === 'multiple_choice')
                        @foreach($question->options as $opt)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox"
                                   name="answers[{{ $question->id }}][]"
                                   id="opt_{{ $opt->id }}" value="{{ $opt->id }}">
                            <label class="form-check-label d-flex align-items-center gap-2" for="opt_{{ $opt->id }}">
                                @if($opt->image)
                                    <img src="{{ Storage::url($opt->image) }}"
                                         style="height:40px;width:40px;object-fit:cover;border-radius:4px">
                                @endif
                                {{ $opt->text }}
                            </label>
                        </div>
                        @endforeach

                    @elseif($question->type === 'number')
                        <input type="number" name="answers[{{ $question->id }}]"
                               class="form-control" step="any" placeholder="Enter a number">

                    @elseif($question->type === 'text')
                        <input type="text" name="answers[{{ $question->id }}]"
                               class="form-control" placeholder="Type your answer">
                    @endif
                </div>
            </div>
            @endforeach

            <button type="submit" class="btn btn-success btn-lg w-100 mb-4">
                <i class="bi bi-check-circle me-2"></i>Submit Quiz
            </button>
        </form>
    </div>
</div>
@endsection
