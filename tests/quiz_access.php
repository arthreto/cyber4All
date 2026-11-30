<?php

namespace App\Models {
    class UtilisateurModel
    {
        public function getUtilisateurById(int $id) { return $GLOBALS['databaseUsers'][$id] ?? null; }
    }
}

namespace {
    require __DIR__ . '/../app/Libraries/QuizAccess.php';

    class AccessTestSession
    {
        public $user;
        public function get($key) { return $this->user; }
    }
    function session() { return $GLOBALS['testSession']; }
    function model($class) { return new $class(); }
    function checkAccess($expected, $message)
    {
        if (\App\Libraries\QuizAccess::contributeur() !== $expected) {
            throw new \RuntimeException($message);
        }
    }

    $testSession = new AccessTestSession();
    $databaseUsers = [];
    checkAccess(false, 'anonymous');
    $testSession->user = (object) ['id' => 1, 'role' => 'contributeur'];
    checkAccess(false, 'deleted user');
    $databaseUsers[1] = (object) ['role' => 'admin'];
    checkAccess(false, 'role revoked');
    $databaseUsers[1]->role = 'contributeur';
    $testSession->user->role = 'admin';
    checkAccess(true, 'role granted');
    print "Quiz access OK\n";
}