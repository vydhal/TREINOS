<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$id = $_GET['id'] ?? 0;

if ($id) {
    // Verificar se o evento pertence ao professor
    $stmt = $pdo->prepare("
        SELECT e.* FROM events e
        JOIN groups g ON e.group_id = g.id
        WHERE e.id = ? AND g.professor_id = ?
    ");
    $stmt->execute([$id, $professorId]);
    $event = $stmt->fetch();
    
    if ($event) {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: /app/professor/events/list.php?success=deleted');
exit();
