<?php

require __DIR__ . '/../app/Libraries/QuizAttempts.php';

use App\Libraries\QuizAttempts;

class QuizTestSession
{
    public array $data = [];
    public function get($key = null) { return $key === null ? $this->data : ($this->data[$key] ?? null); }
    public function set($key, $value) { $this->data[$key] = $value; }
    public function remove($key) { unset($this->data[$key]); }
}

function check($condition, $message)
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

$session = new QuizTestSession();
$session->data['quiz_api'] = ['questions' => []];
$session->data['quiz_web'] = ['questions' => []];
$session->data['quiz_web_' . str_repeat('a', 64)] = ['questions' => []];
$attempts = new QuizAttempts($session);
for ($i = 0; $i < 5; $i++) {
    check($attempts->create($i % 2 ? 'API' : 'web', (string) $i, ['questions' => []], 1000), 'creation');
}
check(! isset($session->data['quiz_web_' . str_repeat('a', 64)]), 'legacy cleanup');
check(! isset($session->data['quiz_api'], $session->data['quiz_web']), 'old top-key cleanup');
check($attempts->create('api', 'extra', [], 1000), 'sixth creation');
check($attempts->get('web', '0', 1000) === null, 'oldest evicted on timestamp tie');
check($attempts->get('api', '1', 2799) !== null, 'valid before expiry');
check($attempts->get('web', '1', 1000) === null, 'wrong top');
$attempts->remove('1');
check($attempts->get('api', '1', 1000) === null, 'consumed');
check($attempts->create('api', 'another', [], 1000), 'slot freed');
check($attempts->create('web', 'next', [], 1000), 'next creation');
check($attempts->get('web', '2', 1000) === null, 'stable eviction after removal');
check($attempts->get('api', 'extra', 1000) !== null, 'newer tied attempt retained');
check($attempts->get('api', 'extra', 2800) === null, 'expiry boundary');
check($attempts->create('web', 'new', [], 2800), 'expired slots freed');

$session = new QuizTestSession();
$attempts = new QuizAttempts($session);
foreach ([1004, 1002, 1003, 1001, 1005] as $i => $created) {
    $session->data['quiz_attempts'][(string) $i] = ['top' => 'web', 'created' => $created, 'data' => []];
}
check($attempts->create('api', 'newest', [], 1005), 'creation with unordered timestamps');
check($attempts->get('web', '3', 1005) === null, 'oldest timestamp evicted');
check($attempts->get('web', '0', 1005) !== null, 'earlier insertion retained');
print "Quiz attempts OK\n";