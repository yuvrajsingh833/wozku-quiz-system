<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

/**
 * Evaluates number-input questions.
 * The correct answer is stored in the first option's text field as a numeric value.
 */
class NumberEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): array
    {
        $correctOption = $question->options->first();

        if (! $correctOption || $value === null || $value === '') {
            return ['is_correct' => false, 'marks_awarded' => 0];
        }

        $isCorrect = (float) $value === (float) $correctOption->text;

        return [
            'is_correct' => $isCorrect,
            'marks_awarded' => $isCorrect ? $question->marks : 0,
        ];
    }
}
