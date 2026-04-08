<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Quiz\Evaluators\EvaluatorRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttemptController extends Controller
{
    public function show(Quiz $quiz): View
    {
        $quiz->load('questions.options');

        return view('attempts.show', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $request->validate([
            'participant_name' => 'required|string|max:255',
        ]);

        $quiz->load('questions.options');

        $attempt = Attempt::create([
            'quiz_id'          => $quiz->id,
            'participant_name' => $request->input('participant_name'),
            'score'            => 0,
            'max_score'        => $quiz->maxScore(),
            'submitted_at'     => now(),
        ]);

        $totalScore = 0;

        foreach ($quiz->questions as $question) {
            $rawValue = $request->input("answers.{$question->id}");

            $evaluator = EvaluatorRegistry::resolve($question->type);
            $result = $evaluator->evaluate($question, $rawValue);

            Answer::create([
                'attempt_id'    => $attempt->id,
                'question_id'   => $question->id,
                'value'         => is_array($rawValue) ? $rawValue : [$rawValue],
                'is_correct'    => $result['is_correct'],
                'marks_awarded' => $result['marks_awarded'],
            ]);

            $totalScore += $result['marks_awarded'];
        }

        $attempt->update(['score' => $totalScore]);

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(Attempt $attempt): View
    {
        $attempt->load('quiz', 'answers.question.options');

        return view('attempts.result', compact('attempt'));
    }
}
