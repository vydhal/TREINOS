<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('aluno');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$studentId = $user['id'];

// Buscar progresso do aluno
$stmt = $pdo->prepare("
    SELECT p.*, a.title as activity_title
    FROM progress p
    JOIN activities a ON p.activity_id = a.id
    WHERE p.student_id = ?
    ORDER BY p.date DESC
");
$stmt->execute([$studentId]);
$progress = $stmt->fetchAll();

// Estatísticas
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM progress WHERE student_id = ?");
$stmt->execute([$studentId]);
$totalActivities = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM student_groups WHERE student_id = ?");
$stmt->execute([$studentId]);
$totalGroups = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Progresso - Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/app/aluno/dashboard.php" class="flex items-center">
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
        <div class="mb-8">
            <a href="/app/aluno/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Meu Progresso</h1>
            <p class="text-gray-600">Acompanhe sua evolução nas atividades</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Atividades Realizadas</p>
                        <p class="text-3xl font-bold text-indigo-600"><?php echo $totalActivities; ?></p>
                    </div>
                    <i class="fas fa-dumbbell text-4xl text-indigo-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Grupos</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $totalGroups; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl text-green-200"></i>
                </div>
            </div>
        </div>

        <!-- Histórico de Progresso -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Histórico de Atividades</h2>
            </div>

            <?php if (empty($progress)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-chart-line text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-600">Nenhuma atividade registrada ainda</p>
                </div>
            <?php else: ?>
                <div class="divide-y">
                    <?php foreach ($progress as $item): ?>
                        <div class="p-6 hover:bg-gray-50 transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-800"><?php echo sanitize($item['activity_title']); ?></h3>
                                    <p class="text-gray-600 text-sm mt-1">Data: <?php echo date('d/m/Y', strtotime($item['date'])); ?></p>
                                    <?php if ($item['notes']): ?>
                                        <p class="text-gray-600 text-sm mt-2"><strong>Observações:</strong> <?php echo sanitize($item['notes']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-indigo-600"><?php echo $item['score'] ?? '-'; ?>%</div>
                                    <p class="text-gray-600 text-xs">Desempenho</p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
