@php $type = $question->type; @endphp

@if($type === 'binary')
    <label class="form-label small fw-semibold">Correct Answer</label>
    <select name="correct_binary" class="form-select form-select-sm">
        @php $correctOpt = $question->options->firstWhere('is_correct', true); @endphp
        <option value="yes" {{ optional($correctOpt)->text === 'Yes' ? 'selected' : '' }}>Yes</option>
        <option value="no"  {{ optional($correctOpt)->text === 'No' ? 'selected' : '' }}>No</option>
    </select>

@elseif(in_array($type, ['number', 'text']))
    <label class="form-label small fw-semibold">Correct Answer</label>
    <input type="{{ $type === 'number' ? 'number' : 'text' }}" name="correct_answer"
           class="form-control form-control-sm" step="any"
           value="{{ optional($question->options->first())->text }}">

@elseif(in_array($type, ['single_choice', 'multiple_choice']))
    <label class="form-label small fw-semibold">Options</label>
    <div class="d-flex gap-2 text-muted small mb-1 px-1">
        <span style="width:90px">Correct?</span>
        <span class="flex-grow-1">Option Text</span>
        <span style="width:130px">Image (optional)</span>
        <span style="width:32px"></span>
    </div>
    <div id="editOptionsListQ{{ $question->id }}">
        @foreach($question->options as $i => $opt)
        @php $inputType = $type === 'multiple_choice' ? 'checkbox' : 'radio'; @endphp
        <div class="d-flex gap-2 align-items-center mb-2 option-row-item p-2 border rounded">
            <div class="d-flex flex-column align-items-center" style="width:80px;min-width:80px">
                <input type="{{ $inputType }}"
                       name="options[is_correct][]" value="{{ $i }}"
                       id="editcorrect_{{ $question->id }}_{{ $i }}"
                       class="form-check-input mb-1" style="width:18px;height:18px"
                       {{ $opt->is_correct ? 'checked' : '' }}>
                <label for="editcorrect_{{ $question->id }}_{{ $i }}"
                       class="text-success fw-semibold" style="font-size:0.7rem;cursor:pointer">✔ Correct</label>
            </div>
            <input type="text" name="options[text][]" class="form-control form-control-sm flex-grow-1"
                   value="{{ $opt->text }}">
            <input type="file" name="options[image][]" class="form-control form-control-sm" style="width:130px" accept="image/*">
            <button type="button" class="btn btn-outline-danger btn-sm"
                    onclick="this.closest('.option-row-item').remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-outline-secondary mt-1"
            onclick="addOptionRow('editOptionsListQ{{ $question->id }}','{{ $type === 'multiple_choice' ? 'checkbox' : 'radio' }}')">
        <i class="bi bi-plus-sm"></i> Add Option
    </button>
@endif
