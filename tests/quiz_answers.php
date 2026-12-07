<?php

require __DIR__ . '/../app/Libraries/QuizAnswerValidator.php';

use App\Libraries\QuizAnswerValidator;

function check($condition, $message)
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

$questions = [
    [
        'id_question' => 7,
        'reponses' => [
            ['id_reponse' => 11],
            ['id_reponse' => 12],
            ['id_reponse' => 13],
            ['id_reponse' => 14],
        ],
        'corrections' => [11],
    ],
    [
        'id_question' => 8,
        'reponses' => [
            ['id_reponse' => 21],
            ['id_reponse' => 22],
            ['id_reponse' => 23],
            ['id_reponse' => 24],
        ],
        'corrections' => [22],
    ],
];

$correction = QuizAnswerValidator::corriger($questions, [7 => '11', 8 => '22']);
check($correction !== null && $correction['score'] === 2, 'one selected answer per question is accepted');

$correction = QuizAnswerValidator::corriger($questions, [7 => '12', 8 => '21']);
check($correction !== null && $correction['score'] === 0, 'incorrect answers are scored');

check(QuizAnswerValidator::corriger($questions, [7 => '11']) === null, 'every question must have an answer');
check(QuizAnswerValidator::corriger($questions, [7 => '', 8 => '22']) === null, 'empty answers are rejected');
check(QuizAnswerValidator::corriger($questions, [7 => '99', 8 => '22']) === null, 'unlisted answers are rejected');
check(QuizAnswerValidator::corriger($questions, [7 => ['11', '12'], 8 => '22']) === null, 'multiple answers are rejected');
check(QuizAnswerValidator::corriger($questions, []) === null, 'missing question answers are rejected');

$questions[0]['corrections'] = [11, 12];
check(QuizAnswerValidator::corriger($questions, [7 => '11', 8 => '22']) === null, 'questions with multiple correct answers are rejected');

print "Quiz answers OK\n";