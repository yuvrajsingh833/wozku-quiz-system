<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

interface QuestionEvaluatorInterface
{
    /**
     * Evaluate the submitted answer for a question.
     *
     * @param  Question  $question  The question being evaluated
     * @param  mixed  $value  The raw submitted answer value
     * @return array{is_correct: bool, marks_awarded: int}
     */
    public function evaluate(Question $question, mixed $value): array;
}
