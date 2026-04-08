<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

/**
 * Evaluates single-choice questions (one correct option from many).
 */
class SingleChoiceEvaluator implements QuestionEvaluatorInterface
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
