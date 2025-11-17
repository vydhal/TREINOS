<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/User.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $userClass = new User();
    $admin = $userClass->getById($id);
    
    if ($admin && $admin['role'] === 'admin') {
        $userClass->delete($id);
    }
}

header('Location: /app/superadmin/admins/list.php?success=deleted');
exit();
