<?php

namespace App\Quiz\Evaluators;

use InvalidArgumentException;

/**
 * Registry that maps question types to their evaluator implementations.
 * Add new question types here — no changes needed elsewhere.
 */
class EvaluatorRegistry
{
    private static array $map = [
        'binary'          => BinaryEvaluator::class,
        'single_choice'   => SingleChoiceEvaluator::class,
        'multiple_choice' => MultipleChoiceEvaluator::class,
        'number'          => NumberEvaluator::class,
        'text'            => TextEvaluator::class,
    ];

    public static function resolve(string $type): QuestionEvaluatorInterface
    {
        if (! array_key_exists($type, self::$map)) {
            throw new InvalidArgumentException("No evaluator registered for question type: {$type}");
        }

        return new (self::$map[$type])();
    }

    public static function supportedTypes(): array
    {
        return array_keys(self::$map);
    }
}
