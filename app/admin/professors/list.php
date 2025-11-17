<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/classes/User.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$userClass = new User();
$tenantId = $user['tenant_id'];

// Buscar todos os professores da secretaria
$stmt = $pdo->prepare("
    SELECT u.*, COUNT(DISTINCT sg.student_id) as total_students
    FROM users u
    LEFT JOIN groups g ON u.id = g.professor_id
    LEFT JOIN student_groups sg ON g.id = sg.group_id
    WHERE u.tenant_id = ? AND u.role = 'professor'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
$stmt->execute([$tenantId]);
$professors = $stmt->fetchAll();

$success = '';
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'created') {
        $success = 'Professor criado com sucesso!';
    } elseif ($_GET['success'] === 'updated') {
        $success = 'Professor atualizado com sucesso!';
    } elseif ($_GET['success'] === 'deleted') {
        $success = 'Professor deletado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professores - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/app/admin/dashboard.php" class="flex items-center">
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
                <a href="/app/admin/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                    <i class="fas fa-arrow-left mr-2"></i>Voltar para dashboard
                </a>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Professores</h1>
                <p class="text-gray-600">Gerencie os professores da secretaria</p>
            </div>
            <a href="/app/admin/professors/create.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i>Novo Professor
            </a>
        </div>

        <?php if ($success): ?>
            <?php echo successMessage($success); ?>
        <?php endif; ?>

        <!-- Tabela de Professores -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <?php if (empty($professors)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-chalkboard-teacher text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-600 mb-4">Nenhum professor cadastrado</p>
                    <a href="/app/admin/professors/create.php" class="text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-plus mr-2"></i>Criar primeiro professor
                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">E-mail</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Alunos</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Cadastro</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($professors as $professor): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-chalkboard-teacher text-blue-600"></i>
                                            </div>
                                            <span class="font-semibold text-gray-800"><?php echo sanitize($professor['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo sanitize($professor['email']); ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            <?php echo $professor['total_students']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($professor['status'] === 'active'): ?>
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Ativo</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        <?php echo date('d/m/Y', strtotime($professor['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="/app/admin/professors/edit.php?id=<?php echo $professor['id']; ?>" class="text-indigo-600 hover:text-indigo-800 p-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/app/admin/professors/delete.php?id=<?php echo $professor['id']; ?>" class="text-red-600 hover:text-red-800 p-2" onclick="return confirm('Tem certeza?')">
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
