<?php

require __DIR__ . '/../app/Libraries/QuizAnswerValidator.php';

use App\Libraries\QuizAnswerValidator;

function check($condition, $message)
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

$questions = [[
    'id_question' => 7,
    'reponses' => [
        ['id_reponse' => 11],
        ['id_reponse' => 12],
        ['id_reponse' => 13],
        ['id_reponse' => 14],
    ],
    'corrections' => [11, 12],
]];

$correction = QuizAnswerValidator::corriger($questions, [7 => ['11', '12']]);
check($correction !== null && $correction['score'] === 1, 'all correct options are accepted');

$correction = QuizAnswerValidator::corriger($questions, [7 => ['11']]);
check($correction !== null && $correction['score'] === 0, 'partial selection is not correct');

$correction = QuizAnswerValidator::corriger($questions, [7 => ['11', '12', '13']]);
check($correction !== null && $correction['score'] === 0, 'extra incorrect option is not correct');

check(QuizAnswerValidator::corriger($questions, [7 => ['11', '99']]) === null, 'unlisted option is rejected');
check(QuizAnswerValidator::corriger($questions, [7 => []]) === null, 'empty selection is rejected');
check(QuizAnswerValidator::corriger($questions, [7 => ['11', '11']]) === null, 'duplicate option is rejected');
check(QuizAnswerValidator::corriger($questions, []) === null, 'missing question answer is rejected');

print "Quiz answers OK\n";