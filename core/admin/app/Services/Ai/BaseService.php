<?php

namespace App\Services\Ai;

use App\Enums\DifficultyLevelEnums;
use App\Enums\QuestionTypeEnum;
use App\Exceptions\CustomWebException;
use App\Models\AiTokenLog;
use App\Models\Language;

abstract class BaseService
{
    protected static ?string $key = null;

    protected static ?int $timeout = 3;

    protected static ?string $api = null;

    protected static ?string $modal = null;

    protected static ?string $prompt = null;

    abstract public function process(?string $prompt = null): array;

    abstract public function getPrompt(): ?string;

    protected function setup(?string $service = 'gemini'): void
    {
        $config = config('services.ai.'.$service);

        if (isset($config['api_key'])) {
            self::$key = $config['api_key'];
        }

        if (isset($config['api_url'])) {
            self::$api = $config['api_url'];
        }

        if (isset($config['model'])) {
            self::$modal = $config['model'];
        }

        if (isset($config['timeout'])) {
            self::$timeout = $config['timeout'];
        }
    }

    /**
     * Set the prompt to generate a given number of questions.
     */
    public function buildQuestionPrompt(QuestionTypeEnum $type, string $topic, string $topic_details, DifficultyLevelEnums $level, int $questionCount, ?string $language = 'English'): self
    {
        $questionType = $type->value;
        $difficulty = $level->value;

        $format = json_encode($this->getQuestionFormat($questionType), JSON_PRETTY_PRINT);

        self::$prompt = <<<PROMPT
        Generate {$questionCount} {$type->label()} quiz questions on the topic "{$topic}" and its subtopic "{$topic_details}" for a "{$difficulty}" level student in {$language}.
        Return the result in the following strict JSON format only, without any extra commentary or markdown:

        $format
        PROMPT;

        return $this;
    }

    /**
     * Set the prompt to translate a given set of questions from one language to another.
     *
     * @param  array  $attributes
     *                             'source_language' => string
     *                             'target_language' => string
     *                             'questions'        => array of questions to translate
     */
    public function buildQuestionTranslationPrompt(array $attributes): self
    {
        if (! isset($attributes['questions'], $attributes['source_language'], $attributes['target_language'])) {
            throw new CustomWebException('Missing required translation attributes.');
        }

        $json_data = json_encode($attributes['questions'], JSON_PRETTY_PRINT);
        self::$prompt = <<<PROMPT
        Translate the following text from {$attributes['source_language']} to {$attributes['target_language']}:

        $json_data

        Return the result in the following strict JSON format only and do not translate the id field, without any extra commentary or markdown:

        [
            {
                "id": "...",
                "question_text": "...",
                "question_explanation": "...",
                "hints": "...",
                "answer_explanation": "..."
            }
        ]

        PROMPT;

        return $this;
    }

    protected function getQuestionFormat(string $type): array
    {
        $baseOptions = [
            ['label' => '...', 'value' => 'A'],
            ['label' => '...', 'value' => 'B'],
            ['label' => '...', 'value' => 'C'],
            ['label' => '...', 'value' => 'D'],
        ];

        return match ($type) {
            'multiple_choice', 'single_choice' => [[
                'question_text' => '...',
                'question_explanation' => '...',
                'hints' => '...',
                'options' => $baseOptions,
                'correct_answers' => $type === 'multiple_choice' ? ['A', 'C'] : ['C'],
                'answer_explanation' => '...',
            ]],
            'true_false' => [[
                'question_text' => '...',
                'question_explanation' => '...',
                'hints' => '...',
                'options' => [
                    ['label' => 'True', 'value' => 'A'],
                    ['label' => 'False', 'value' => 'B'],
                ],
                'correct_answers' => ['A'],
                'answer_explanation' => '...',
            ]],
            'fill_in_the_blank' => [[
                'question_text' => '...',
                'question_explanation' => '...',
                'hints' => '...',
                'options' => $baseOptions,
                'correct_answers' => ['A', 'C', 'D'],
                'answer_explanation' => '...',
            ]],
            default => [],
        };
    }

    /**
     * Store the usage of the AI token in the database.
     *
     * @param  array  $attributes
     *                             'model' => string
     *                             'prompt_token_count' => int
     *                             'completion_tokens' => int
     *                             'total_token_count' => int
     */
    protected function storeTokenUsage(array $attributes): void
    {
        AiTokenLog::create($attributes);
    }
}
