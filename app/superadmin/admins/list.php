<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/classes/User.php';
require_once __DIR__ . '/../../../src/classes/Tenant.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$userClass = new User();
$tenantClass = new Tenant();

// Buscar todos os admins
$stmt = $pdo->prepare("
    SELECT u.*, t.name as tenant_name
    FROM users u
    LEFT JOIN tenants t ON u.tenant_id = t.id
    WHERE u.role = 'admin'
    ORDER BY u.created_at DESC
");
$stmt->execute();
$admins = $stmt->fetchAll();

$success = '';
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'created') {
        $success = 'Administrador criado com sucesso!';
    } elseif ($_GET['success'] === 'updated') {
        $success = 'Administrador atualizado com sucesso!';
    } elseif ($_GET['success'] === 'deleted') {
        $success = 'Administrador deletado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administradores - Superadmin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/app/superadmin/dashboard.php" class="flex items-center">
                        <i class="fas fa-running text-2xl mr-3"></i>
                        <span class="text-xl font-bold">Sistema de Esportes</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm"><?php echo sanitize($user['name']); ?></span>
                    <a href="/app/logout.php" class="bg-indigo-700 hover:bg-indigo-800 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="/app/superadmin/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                    <i class="fas fa-arrow-left mr-2"></i>Voltar para dashboard
                </a>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Administradores</h1>
                <p class="text-gray-600">Gerencie os administradores das secretarias</p>
            </div>
            <a href="/app/superadmin/admins/create.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i>Novo Administrador
            </a>
        </div>

        <?php if ($success): ?>
            <?php echo successMessage($success); ?>
        <?php endif; ?>

        <!-- Tabela de Admins -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <?php if (empty($admins)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-user-tie text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-600 mb-4">Nenhum administrador cadastrado</p>
                    <a href="/app/superadmin/admins/create.php" class="text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-plus mr-2"></i>Criar primeiro administrador
                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">E-mail</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Secretaria</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Cadastro</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($admins as $admin): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user-tie text-indigo-600"></i>
                                            </div>
                                            <span class="font-semibold text-gray-800"><?php echo sanitize($admin['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo sanitize($admin['email']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php if ($admin['tenant_id']): ?>
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                                <?php echo sanitize($admin['tenant_name']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-500 text-sm">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($admin['status'] === 'active'): ?>
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Ativo</span>
                                        <?php elseif ($admin['status'] === 'inactive'): ?>
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Inativo</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Suspenso</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        <?php echo date('d/m/Y', strtotime($admin['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="/app/superadmin/admins/edit.php?id=<?php echo $admin['id']; ?>" class="text-indigo-600 hover:text-indigo-800 p-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/app/superadmin/admins/delete.php?id=<?php echo $admin['id']; ?>" class="text-red-600 hover:text-red-800 p-2" onclick="return confirm('Tem certeza?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
