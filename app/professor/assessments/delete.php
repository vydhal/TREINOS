<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$id = $_GET['id'] ?? 0;

if ($id) {
    // Verificar se a avaliação pertence ao professor
    $stmt = $pdo->prepare("
        SELECT p.* FROM progress p
        JOIN activities a ON p.activity_id = a.id
        JOIN groups g ON a.group_id = g.id
        WHERE p.id = ? AND g.professor_id = ?
    ");
    $stmt->execute([$id, $professorId]);
    $assessment = $stmt->fetch();
    
    if ($assessment) {
        $stmt = $pdo->prepare("DELETE FROM progress WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: /app/professor/assessments/list.php?success=deleted');
exit();
