<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Quiz\Evaluators\EvaluatorRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validate([
            'type'      => 'required|in:' . implode(',', EvaluatorRegistry::supportedTypes()),
            'content'   => 'required|string',
            'image'     => 'nullable|image|max:2048',
            'video_url' => 'nullable|url',
            'marks'     => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('questions', 'public');
        }

        $data['order'] = $quiz->questions()->max('order') + 1;

        $question = $quiz->questions()->create($data);

        $this->saveOptions($request, $question);

        return back()->with('success', 'Question added.');
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $request->validate([
            'type'      => 'required|in:' . implode(',', EvaluatorRegistry::supportedTypes()),
            'content'   => 'required|string',
            'image'     => 'nullable|image|max:2048',
            'video_url' => 'nullable|url',
            'marks'     => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            if ($question->image) {
                Storage::disk('public')->delete($question->image);
            }
            $data['image'] = $request->file('image')->store('questions', 'public');
        }

        $question->update($data);

        // Re-create options
        $question->options()->delete();
        $this->saveOptions($request, $question);

        return back()->with('success', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $quizId = $question->quiz_id;

        if ($question->image) {
            Storage::disk('public')->delete($question->image);
        }

        $question->delete();

        return redirect()->route('quizzes.edit', $quizId)->with('success', 'Question deleted.');
    }

    private function saveOptions(Request $request, Question $question): void
    {
        $type = $question->type;

        // Binary: auto-generate Yes/No options
        if ($type === 'binary') {
            $correctValue = $request->input('correct_binary', 'yes');
            $question->options()->createMany([
                ['text' => 'Yes', 'is_correct' => $correctValue === 'yes', 'order' => 1],
                ['text' => 'No',  'is_correct' => $correctValue === 'no',  'order' => 2],
            ]);
            return;
        }

        // Number / Text: single "option" stores the correct answer
        if (in_array($type, ['number', 'text'])) {
            $correct = $request->input('correct_answer', '');
            $question->options()->create(['text' => $correct, 'is_correct' => true, 'order' => 1]);
            return;
        }

        // Single / Multiple choice: build from posted options array
        $texts      = $request->input('options.text', []);
        $images     = $request->file('options.image', []);
        $isCorrects = $request->input('options.is_correct', []);

        foreach ($texts as $i => $text) {
            $imagePath = null;
            if (! empty($images[$i])) {
                $imagePath = $images[$i]->store('options', 'public');
            }

            $question->options()->create([
                'text'       => $text ?: null,
                'image'      => $imagePath,
                'is_correct' => in_array((string) $i, array_map('strval', (array) $isCorrects)),
                'order'      => $i + 1,
            ]);
        }
    }
}
