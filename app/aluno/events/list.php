<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('aluno');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$studentId = $user['id'];

// Buscar eventos dos grupos do aluno
$stmt = $pdo->prepare("
    SELECT DISTINCT e.*, g.name as group_name
    FROM events e
    JOIN groups g ON e.group_id = g.id
    JOIN student_groups sg ON g.id = sg.group_id
    WHERE sg.student_id = ?
    ORDER BY e.date DESC
");
$stmt->execute([$studentId]);
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - Aluno</title>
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
            <h1 class="text-3xl font-bold text-gray-800">Eventos</h1>
            <p class="text-gray-600">Confira os eventos dos seus grupos</p>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <?php if (empty($events)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-calendar text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-600">Nenhum evento cadastrado</p>
                </div>
            <?php else: ?>
                <div class="space-y-4 p-6">
                    <?php foreach ($events as $event): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-800"><?php echo sanitize($event['title']); ?></h3>
                                    <p class="text-gray-600 text-sm mt-1"><?php echo sanitize($event['description'] ?? ''); ?></p>
                                    <div class="flex items-center space-x-4 mt-3 text-sm text-gray-600">
                                        <span><i class="fas fa-calendar mr-2"></i><?php echo date('d/m/Y', strtotime($event['date'])); ?></span>
                                        <span><i class="fas fa-users mr-2"></i><?php echo sanitize($event['group_name']); ?></span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Evento</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
