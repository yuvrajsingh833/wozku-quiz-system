<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

/**
 * Evaluates text-input questions.
 * Case-insensitive exact match against the correct answer stored in the first option's text.
 */
class TextEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): array
    {
        $correctOption = $question->options->first();

        if (! $correctOption || $value === null || $value === '') {
            return ['is_correct' => false, 'marks_awarded' => 0];
        }

        $isCorrect = strtolower(trim((string) $value)) === strtolower(trim($correctOption->text));

        return [
            'is_correct' => $isCorrect,
            'marks_awarded' => $isCorrect ? $question->marks : 0,
        ];
    }
}
