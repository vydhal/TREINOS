<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/Tenant.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$tenantClass = new Tenant();
$tenants = $tenantClass->getAll();

$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Secretarias - Superadmin</title>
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
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Gerenciar Secretarias</h1>
                <p class="text-gray-600">Cadastre e gerencie as secretarias do sistema</p>
            </div>
            <a href="/app/superadmin/tenants/create.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition shadow-lg">
                <i class="fas fa-plus mr-2"></i>Nova Secretaria
            </a>
        </div>

        <?php if ($success === 'created'): ?>
            <?php echo successMessage('Secretaria criada com sucesso!'); ?>
        <?php elseif ($success === 'updated'): ?>
            <?php echo successMessage('Secretaria atualizada com sucesso!'); ?>
        <?php elseif ($success === 'deleted'): ?>
            <?php echo successMessage('Secretaria excluída com sucesso!'); ?>
        <?php endif; ?>

        <!-- Lista de Secretarias -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($tenants)): ?>
                <div class="col-span-full bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-building text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Nenhuma secretaria cadastrada</h3>
                    <p class="text-gray-500 mb-6">Comece criando sua primeira secretaria</p>
                    <a href="/app/superadmin/tenants/create.php" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-plus mr-2"></i>Criar Secretaria
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($tenants as $tenant): 
                    $stats = $tenantClass->getStats($tenant['id']);
                ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                        <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <?php if ($tenant['logo']): ?>
                                <img src="<?php echo sanitize($tenant['logo']); ?>" alt="Logo" class="h-20 w-20 object-contain bg-white rounded-full p-2">
                            <?php else: ?>
                                <i class="fas fa-building text-6xl text-white opacity-50"></i>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-gray-800"><?php echo sanitize($tenant['name']); ?></h3>
                                <?php if ($tenant['status'] === 'active'): ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Ativa
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Inativa
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="text-center p-3 bg-gray-50 rounded-lg">
                                    <p class="text-2xl font-bold text-indigo-600"><?php echo $stats['professors']; ?></p>
                                    <p class="text-xs text-gray-600">Professores</p>
                                </div>
                                <div class="text-center p-3 bg-gray-50 rounded-lg">
                                    <p class="text-2xl font-bold text-green-600"><?php echo $stats['students']; ?></p>
                                    <p class="text-xs text-gray-600">Alunos</p>
                                </div>
                                <div class="text-center p-3 bg-gray-50 rounded-lg">
                                    <p class="text-2xl font-bold text-purple-600"><?php echo $stats['sports']; ?></p>
                                    <p class="text-xs text-gray-600">Modalidades</p>
                                </div>
                                <div class="text-center p-3 bg-gray-50 rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600"><?php echo $stats['groups']; ?></p>
                                    <p class="text-xs text-gray-600">Grupos</p>
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <a href="/app/superadmin/tenants/edit.php?id=<?php echo $tenant['id']; ?>" class="flex-1 bg-indigo-600 text-white text-center py-2 rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-edit mr-2"></i>Editar
                                </a>
                                <button onclick="confirmDelete(<?php echo $tenant['id']; ?>, '<?php echo sanitize($tenant['name']); ?>')" class="flex-1 bg-red-600 text-white text-center py-2 rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-trash mr-2"></i>Excluir
                                </button>
                            </div>

                            <p class="text-xs text-gray-500 mt-4 text-center">
                                Criado em <?php echo formatDate($tenant['created_at']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            if (confirm(`Tem certeza que deseja excluir a secretaria "${name}"?\n\nEsta ação irá excluir todos os dados relacionados (professores, alunos, atividades, etc.) e não pode ser desfeita.`)) {
                window.location.href = `/app/superadmin/tenants/delete.php?id=${id}`;
            }
        }
    </script>
</body>
</html>
