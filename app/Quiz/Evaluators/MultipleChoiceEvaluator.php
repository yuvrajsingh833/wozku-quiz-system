<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

/**
 * Evaluates multiple-choice questions.
 * Full marks only if the selected set exactly matches all correct options.
 */
class MultipleChoiceEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): array
    {
        $selectedIds = array_map('intval', (array) $value);
        sort($selectedIds);

        $correctIds = $question->options
            ->where('is_correct', true)
            ->pluck('id')
            ->sort()
            ->values()
            ->toArray();

        $isCorrect = $selectedIds === $correctIds;

        return [
            'is_correct' => $isCorrect,
            'marks_awarded' => $isCorrect ? $question->marks : 0,
        ];
    }
}
