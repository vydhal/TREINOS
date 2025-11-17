<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM groups WHERE id = ? AND professor_id = ?");
    $stmt->execute([$id, $professorId]);
}

header('Location: /app/professor/groups/list.php?success=deleted');
exit();
