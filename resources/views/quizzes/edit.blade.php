@extends('layouts.app')

@section('title', 'Edit: ' . $quiz->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">{{ $quiz->title }}</h3>
        <small class="text-muted">Quiz Editor</small>
    </div>
    <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-eye me-1"></i>Preview & Start
    </a>
</div>

<div class="row g-4">
    {{-- Left: Quiz settings --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white"><h6 class="mb-0">Quiz Settings</h6></div>
            <div class="card-body">
                <form action="{{ route('quizzes.update', $quiz) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control form-control-sm"
                               value="{{ old('title', $quiz->title) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" class="form-control form-control-sm"
                                  rows="2">{{ old('description', $quiz->description) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Save Settings</button>
                </form>
            </div>
        </div>

        {{-- Add Question Form --}}
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Add Question</h6></div>
            <div class="card-body">
                <form action="{{ route('questions.store', $quiz) }}" method="POST" enctype="multipart/form-data" id="addQuestionForm">
                    @csrf

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Type</label>
                        <select name="type" class="form-select form-select-sm" id="questionType">
                            <option value="binary">Binary (Yes/No)</option>
                            <option value="single_choice">Single Choice</option>
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="number">Number Input</option>
                            <option value="text">Text Input</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Question Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control form-control-sm" rows="3"
                                  placeholder="Supports HTML..."></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Image (optional)</label>
                        <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Video URL (optional)</label>
                        <input type="url" name="video_url" class="form-control form-control-sm"
                               placeholder="https://youtube.com/...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Marks</label>
                        <input type="number" name="marks" class="form-control form-control-sm" value="1" min="1">
                    </div>

                    {{-- Dynamic options section --}}
                    <div id="optionsSection"></div>

                    <button type="submit" class="btn btn-sm btn-success w-100">
                        <i class="bi bi-plus-lg me-1"></i>Add Question
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: Existing questions --}}
    <div class="col-lg-8">
        <h6 class="text-muted mb-3">
            {{ $quiz->questions->count() }} Question{{ $quiz->questions->count() !== 1 ? 's' : '' }}
        </h6>

        @forelse($quiz->questions as $index => $question)
        <div class="card mb-3 question-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-muted">#{{ $index + 1 }}</span>
                        <span class="badge bg-primary badge-type">{{ str_replace('_', ' ', $question->type) }}</span>
                        <span class="badge bg-secondary">{{ $question->marks }} mark{{ $question->marks !== 1 ? 's' : '' }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="collapse"
                                data-bs-target="#editQ{{ $question->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('questions.destroy', $question) }}" method="POST"
                              onsubmit="return confirm('Delete this question?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>

                <div class="mb-2">{!! $question->content !!}</div>

                @if($question->image)
                    <img src="{{ Storage::url($question->image) }}" class="img-thumbnail mb-2" style="max-height:120px">
                @endif

                @if($question->video_url)
                    <div class="mb-2">
                        <a href="{{ $question->video_url }}" target="_blank" class="small text-primary">
                            <i class="bi bi-play-circle me-1"></i>{{ $question->video_url }}
                        </a>
                    </div>
                @endif

                {{-- Options preview --}}
                @if($question->options->count())
                <div class="mt-2">
                    @foreach($question->options as $opt)
                    <div class="option-row d-flex align-items-center gap-2">
                        @if($opt->image)
                            <img src="{{ Storage::url($opt->image) }}" style="height:32px;width:32px;object-fit:cover;border-radius:4px">
                        @endif
                        <span class="small">{{ $opt->text ?: '(image only)' }}</span>
                        @if($opt->is_correct)
                            <span class="correct-badge ms-auto">Correct</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Inline edit form --}}
                <div class="collapse mt-3" id="editQ{{ $question->id }}">
                    <hr>
                    <form action="{{ route('questions.update', $question) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Type</label>
                                <select name="type" class="form-select form-select-sm editQuestionType"
                                        data-question-id="{{ $question->id }}">
                                    @foreach(['binary','single_choice','multiple_choice','number','text'] as $t)
                                    <option value="{{ $t }}" {{ $question->type === $t ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_',' ',$t)) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Marks</label>
                                <input type="number" name="marks" class="form-control form-control-sm"
                                       value="{{ $question->marks }}" min="1">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Content</label>
                                <textarea name="content" class="form-control form-control-sm" rows="2">{{ $question->content }}</textarea>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Replace Image</label>
                                <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold">Video URL</label>
                                <input type="url" name="video_url" class="form-control form-control-sm"
                                       value="{{ $question->video_url }}">
                            </div>
                            <div class="col-12" id="editOptionsSection{{ $question->id }}">
                                @include('partials.edit-options', ['question' => $question])
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-chat-square-dots display-5 d-block mb-2"></i>
                No questions yet. Use the form on the left to add questions.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
const optionTemplates = {
    binary: `
        <div class="mb-2">
            <label class="form-label small fw-semibold">Correct Answer</label>
            <select name="correct_binary" class="form-select form-select-sm">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>`,
    single_choice: (prefix='') => buildChoiceOptions(prefix, false),
    multiple_choice: (prefix='') => buildChoiceOptions(prefix, true),
    number: `
        <div class="mb-2">
            <label class="form-label small fw-semibold">Correct Answer (number)</label>
            <input type="number" name="correct_answer" class="form-control form-control-sm" step="any" placeholder="e.g. 42">
        </div>`,
    text: `
        <div class="mb-2">
            <label class="form-label small fw-semibold">Correct Answer (text)</label>
            <input type="text" name="correct_answer" class="form-control form-control-sm" placeholder="Expected answer">
        </div>`,
};

function buildChoiceOptions(prefix, multiple) {
    const inputType = multiple ? 'checkbox' : 'radio';
    let html = `<div class="mb-1">
        <label class="form-label small fw-semibold">Options</label>
        <div class="d-flex gap-2 text-muted small mb-1 px-1">
            <span style="width:90px">Correct?</span>
            <span class="flex-grow-1">Option Text</span>
            <span style="width:130px">Image (optional)</span>
            <span style="width:32px"></span>
        </div>
        <div id="${prefix}optionsList">`;
    for (let i = 0; i < 2; i++) {
        html += optionRow(i, inputType, prefix);
    }
    html += `</div>
        <button type="button" class="btn btn-sm btn-outline-secondary mt-1"
            onclick="addOptionRow('${prefix}optionsList','${inputType}','${prefix}')">
            <i class="bi bi-plus-sm"></i> Add Option
        </button></div>`;
    return html;
}

function optionRow(i, inputType, prefix='') {
    const label = inputType === 'checkbox' ? 'Correct' : 'Correct';
    return `<div class="d-flex gap-2 align-items-center mb-2 option-row-item p-2 border rounded">
        <div class="d-flex flex-column align-items-center" style="width:80px;min-width:80px">
            <input type="${inputType}" name="options[is_correct][]" value="${i}"
                   id="correct_${prefix}${i}"
                   class="form-check-input mb-1" style="width:18px;height:18px"
                   ${inputType === 'radio' ? `onclick="syncRadioValues(this,'${prefix}optionsList')"` : ''}>
            <label for="correct_${prefix}${i}" class="text-success fw-semibold" style="font-size:0.7rem;cursor:pointer">✔ Correct</label>
        </div>
        <input type="text" name="options[text][]" class="form-control form-control-sm flex-grow-1"
               placeholder="Option text">
        <input type="file" name="options[image][]" class="form-control form-control-sm" style="width:130px" accept="image/*">
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.option-row-item').remove()">
            <i class="bi bi-x"></i>
        </button>
    </div>`;
}

function addOptionRow(listId, inputType, prefix) {
    const list = document.getElementById(listId);
    const i = list.querySelectorAll('.option-row-item').length;
    const div = document.createElement('div');
    div.innerHTML = optionRow(i, inputType, prefix);
    list.appendChild(div.firstElementChild);
}

function syncRadioValues(radio, listId) {
    const list = document.getElementById(listId);
    const radios = list.querySelectorAll('input[type=radio]');
    radios.forEach((r, idx) => { r.value = idx; });
    radio.value = Array.from(radios).indexOf(radio);
}

function renderOptions(type, containerId, prefix='') {
    const container = document.getElementById(containerId);
    if (!container) return;
    if (type === 'binary') container.innerHTML = optionTemplates.binary;
    else if (type === 'single_choice') container.innerHTML = optionTemplates.single_choice(prefix);
    else if (type === 'multiple_choice') container.innerHTML = optionTemplates.multiple_choice(prefix);
    else if (type === 'number') container.innerHTML = optionTemplates.number;
    else if (type === 'text') container.innerHTML = optionTemplates.text;
    else container.innerHTML = '';
}

// Add-question form
document.getElementById('questionType').addEventListener('change', function() {
    renderOptions(this.value, 'optionsSection');
});
renderOptions(document.getElementById('questionType').value, 'optionsSection');

// Edit question forms
document.querySelectorAll('.editQuestionType').forEach(sel => {
    const qId = sel.dataset.questionId;
    sel.addEventListener('change', function() {
        renderOptions(this.value, `editOptionsSection${qId}`, `edit${qId}_`);
    });
});
</script>
@endpush
