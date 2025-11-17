<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/Tenant.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $tenantClass = new Tenant();
    $tenantClass->delete($id);
}

header('Location: /app/superadmin/tenants/list.php?success=deleted');
exit();
