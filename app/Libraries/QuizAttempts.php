<?php

namespace App\Libraries;

/** Gère les tentatives de quiz temporaires stockées dans la session utilisateur. */
class QuizAttempts
{
    // Une session conserve au plus cinq tentatives pendant trente minutes.
    private const KEY = 'quiz_attempts';
    private const LIMIT = 5;
    private const TTL = 1800;

    public function __construct(private $session)
    {
    }

    /** Nettoie les tentatives expirées et renvoie celles encore valides. */
    private function active(int $now): array
    {
        foreach ($this->session->get() as $key => $value) {
            if (is_string($key) && (in_array($key, ['quiz_api', 'quiz_web'], true)
                || preg_match('/\Aquiz_.+_[a-f0-9]{64}\z/', $key))) {
                $this->session->remove($key);
            }
        }
        $attempts = $this->session->get(self::KEY);
        $attempts = is_array($attempts) ? $attempts : [];
        foreach ($attempts as $token => $attempt) {
            if (! is_array($attempt) || ! isset($attempt['created']) || ! is_int($attempt['created'])
                || $attempt['created'] > $now || $now - $attempt['created'] >= self::TTL) {
                unset($attempts[$token]);
            }
        }
        $this->session->set(self::KEY, $attempts);
        return $attempts;
    }

    /** Enregistre une tentative, en limitant le nombre de quiz conservés par session. */
    public function create(string $top, string $token, array $data, int $now): bool
    {
        $attempts = $this->active($now);
        unset($attempts[$token]);
        while (count($attempts) >= self::LIMIT) {
            $oldestToken = null;
            $oldestTime = null;
            foreach ($attempts as $existingToken => $attempt) {
                if ($oldestTime === null || $attempt['created'] < $oldestTime) {
                    $oldestToken = $existingToken;
                    $oldestTime = $attempt['created'];
                }
            }
            unset($attempts[$oldestToken]);
        }
        $attempts[$token] = ['top' => strtolower($top), 'created' => $now, 'data' => $data];
        $this->session->set(self::KEY, $attempts);
        return true;
    }

    /** Retourne une tentative active uniquement si elle appartient au top demandé. */
    public function get(string $top, string $token, int $now): ?array
    {
        $attempt = $this->active($now)[$token] ?? null;
        return is_array($attempt) && ($attempt['top'] ?? null) === strtolower($top)
            && is_array($attempt['data'] ?? null) ? $attempt['data'] : null;
    }

    /** Retire de la session la tentative correspondant au jeton. */
    public function remove(string $token): void
    {
        $attempts = $this->session->get(self::KEY);
        $attempts = is_array($attempts) ? $attempts : [];
        unset($attempts[$token]);
        $this->session->set(self::KEY, $attempts);
    }
}