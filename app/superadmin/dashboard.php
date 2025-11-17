<?php
require_once __DIR__ . '/../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../src/classes/Tenant.php';
require_once __DIR__ . '/../../src/classes/User.php';
require_once __DIR__ . '/../../src/helpers/functions.php';

$user = Auth::user();
$tenantClass = new Tenant();
$userClass = new User();

// Estatísticas gerais
$tenants = $tenantClass->getAll();
$totalTenants = count($tenants);
$activeTenants = count(array_filter($tenants, fn($t) => $t['status'] === 'active'));
$admins = $userClass->getAllAdmins();
$totalAdmins = count($admins);

// Calcular totais de professores e alunos
$totalProfessors = 0;
$totalStudents = 0;
foreach ($tenants as $tenant) {
    $stats = $tenantClass->getStats($tenant['id']);
    $totalProfessors += $stats['professors'];
    $totalStudents += $stats['students'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Superadmin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-running text-2xl mr-3"></i>
                    <span class="text-xl font-bold">Sistema de Esportes</span>
                    <span class="ml-4 px-3 py-1 bg-indigo-800 rounded-full text-xs font-semibold">SUPERADMIN</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm"><i class="fas fa-user-shield mr-2"></i><?php echo sanitize($user['name']); ?></span>
                    <a href="/app/logout.php" class="bg-indigo-700 hover:bg-indigo-800 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Sair
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard do Superadministrador</h1>
            <p class="text-gray-600">Visão geral de todas as secretarias e usuários do sistema</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-indigo-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total de Secretarias</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalTenants; ?></p>
                        <p class="text-green-600 text-xs mt-1"><?php echo $activeTenants; ?> ativas</p>
                    </div>
                    <div class="bg-indigo-100 p-4 rounded-full">
                        <i class="fas fa-building text-2xl text-indigo-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Administradores</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalAdmins; ?></p>
                        <p class="text-gray-500 text-xs mt-1">Total de admins</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-user-tie text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Professores</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalProfessors; ?></p>
                        <p class="text-gray-500 text-xs mt-1">Em todas secretarias</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-chalkboard-teacher text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Alunos</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalStudents; ?></p>
                        <p class="text-gray-500 text-xs mt-1">Total no sistema</p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-users text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu de Ações -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <a href="/app/superadmin/tenants/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="bg-indigo-100 p-4 rounded-full mr-4">
                        <i class="fas fa-building text-3xl text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Gerenciar Secretarias</h3>
                        <p class="text-gray-600">Criar, editar e visualizar secretarias</p>
                    </div>
                </div>
            </a>

            <a href="/app/superadmin/admins/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="bg-green-100 p-4 rounded-full mr-4">
                        <i class="fas fa-user-tie text-3xl text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Gerenciar Administradores</h3>
                        <p class="text-gray-600">Criar e gerenciar admins das secretarias</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Lista de Secretarias -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Secretarias Cadastradas</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nome</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Professores</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alunos</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Criado em</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($tenants)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-2 block"></i>
                                    Nenhuma secretaria cadastrada ainda.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($tenants as $tenant): 
                                $stats = $tenantClass->getStats($tenant['id']);
                            ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-gray-800"><?php echo sanitize($tenant['name']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($tenant['status'] === 'active'): ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>Ativa
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>Inativa
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        <?php echo $stats['professors']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        <?php echo $stats['students']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo formatDate($tenant['created_at']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="/app/superadmin/tenants/edit.php?id=<?php echo $tenant['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
