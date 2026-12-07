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
            $selectionPostee = $postees[$idQuestion] ?? null;
            if (! is_array($selectionPostee) || $selectionPostee === []) {
                return null;
            }

            $idsChoix = array_map(static fn ($reponse) => (int) $reponse['id_reponse'], $question['reponses'] ?? []);
            $selection = [];
            foreach ($selectionPostee as $idReponse) {
                if (! is_scalar($idReponse)) {
                    return null;
                }

                $idReponse = filter_var((string) $idReponse, FILTER_VALIDATE_INT);
                if ($idReponse === false || $idReponse <= 0 || ! in_array($idReponse, $idsChoix, true)
                    || in_array($idReponse, $selection, true)) {
                    return null;
                }

                $selection[] = (int) $idReponse;
            }

            $bonnes = array_map('intval', $question['corrections'] ?? []);
            if ($bonnes === []) {
                return null;
            }

            $selectionTriee = $selection;
            $bonnesTriees = $bonnes;
            sort($selectionTriee, SORT_NUMERIC);
            sort($bonnesTriees, SORT_NUMERIC);
            if ($selectionTriee === $bonnesTriees) {
                $score++;
            }

            $details[$idQuestion] = ['choisies' => $selection, 'bonnes' => $bonnes];
        }

        return ['score' => $score, 'details' => $details];
    }
}