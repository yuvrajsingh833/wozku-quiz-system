<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

/**
 * Evaluates Yes/No or True/False questions.
 * The correct answer is the option marked is_correct = true.
 */
class BinaryEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): array
    {
        $selectedId = (int) $value;
        $correctOption = $question->options->firstWhere('is_correct', true);

        $isCorrect = $correctOption && $correctOption->id === $selectedId;

        return [
            'is_correct' => $isCorrect,
            'marks_awarded' => $isCorrect ? $question->marks : 0,
        ];
    }
}
