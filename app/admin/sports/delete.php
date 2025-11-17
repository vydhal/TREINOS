<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../../src/classes/Database.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$tenantId = $user['tenant_id'];

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM sports WHERE id = ? AND tenant_id = ?");
    $stmt->execute([$id, $tenantId]);
}

header('Location: /app/admin/sports/list.php?success=deleted');
exit();
