<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$id = $_GET['id'] ?? 0;

if ($id) {
    // Verificar se a atividade pertence ao professor
    $stmt = $pdo->prepare("
        SELECT a.* FROM activities a
        JOIN groups g ON a.group_id = g.id
        WHERE a.id = ? AND g.professor_id = ?
    ");
    $stmt->execute([$id, $professorId]);
    $activity = $stmt->fetch();
    
    if ($activity) {
        $stmt = $pdo->prepare("DELETE FROM activities WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: /app/professor/activities/list.php?success=deleted');
exit();
