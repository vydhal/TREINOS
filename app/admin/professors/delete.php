<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../../src/classes/User.php';

$user = Auth::user();
$id = $_GET['id'] ?? 0;
$tenantId = $user['tenant_id'];

if ($id) {
    $userClass = new User();
    $professor = $userClass->getById($id);
    
    if ($professor && $professor['role'] === 'professor' && $professor['tenant_id'] == $tenantId) {
        $userClass->delete($id);
    }
}

header('Location: /app/admin/professors/list.php?success=deleted');
exit();
