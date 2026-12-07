<?php

namespace App\Libraries;

class QuizAnswerValidator
{
    public static function corriger(array $questions, $postees): ?array
    {
        if ($questions === [] || ! is_array($postees) || count($postees) !== count($questions)) {
            return null;
        }

        $idsQuestions = array_map(static fn ($question) => (int) $question['id_question'], $questions);
        foreach (array_keys($postees) as $idQuestionPoste) {
            if (! is_scalar($idQuestionPoste) || filter_var((string) $idQuestionPoste, FILTER_VALIDATE_INT) === false
                || ! in_array((int) $idQuestionPoste, $idsQuestions, true)) {
                return null;
            }
        }

        $score = 0;
        $details = [];
        foreach ($questions as $question) {
            $idQuestion = (int) $question['id_question'];
            $reponsePostee = $postees[$idQuestion] ?? null;
            if (! is_scalar($reponsePostee)) {
                return null;
            }

            $idsChoix = array_map(static fn ($reponse) => (int) $reponse['id_reponse'], $question['reponses'] ?? []);
            $idReponse = filter_var((string) $reponsePostee, FILTER_VALIDATE_INT);
            if ($idReponse === false || $idReponse <= 0 || ! in_array($idReponse, $idsChoix, true)) {
                return null;
            }

            $bonnes = array_map('intval', $question['corrections'] ?? []);
            if (count($bonnes) !== 1) {
                return null;
            }

            $selection = [(int) $idReponse];
            if ($selection[0] === $bonnes[0]) {
                $score++;
            }

            $details[$idQuestion] = ['choisies' => $selection, 'bonnes' => $bonnes];
        }

        return ['score' => $score, 'details' => $details];
    }
}