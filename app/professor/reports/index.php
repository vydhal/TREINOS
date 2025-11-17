<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

// Estatísticas gerais
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM groups WHERE professor_id = ?");
$stmt->execute([$professorId]);
$totalGroups = $stmt->fetch()['total'];

$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT sg.student_id) as total FROM student_groups sg
    JOIN groups g ON sg.group_id = g.id
    WHERE g.professor_id = ?
");
$stmt->execute([$professorId]);
$totalStudents = $stmt->fetch()['total'];

$stmt = $pdo->prepare("
    SELECT COUNT(*) as total FROM activities a
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
");
$stmt->execute([$professorId]);
$totalActivities = $stmt->fetch()['total'];

$stmt = $pdo->prepare("
    SELECT COUNT(*) as total FROM progress p
    JOIN activities a ON p.activity_id = a.id
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
");
$stmt->execute([$professorId]);
$totalAssessments = $stmt->fetch()['total'];

// Desempenho médio dos alunos
$stmt = $pdo->prepare("
    SELECT AVG(p.score) as average FROM progress p
    JOIN activities a ON p.activity_id = a.id
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
");
$stmt->execute([$professorId]);
$averageScore = $stmt->fetch()['average'] ?? 0;

// Top 5 alunos com melhor desempenho
$stmt = $pdo->prepare("
    SELECT u.name, AVG(p.score) as avg_score FROM users u
    JOIN progress p ON u.id = p.student_id
    JOIN activities a ON p.activity_id = a.id
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
    GROUP BY u.id
    ORDER BY avg_score DESC
    LIMIT 5
");
$stmt->execute([$professorId]);
$topStudents = $stmt->fetchAll();

// Grupos com mais alunos
$stmt = $pdo->prepare("
    SELECT g.name, COUNT(DISTINCT sg.student_id) as total_students FROM groups g
    LEFT JOIN student_groups sg ON g.id = sg.group_id
    WHERE g.professor_id = ?
    GROUP BY g.id
    ORDER BY total_students DESC
");
$stmt->execute([$professorId]);
$groupsStats = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/app/professor/dashboard.php" class="flex items-center">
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
            <a href="/app/professor/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Relatórios</h1>
            <p class="text-gray-600">Análise de desempenho e atividades</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Grupos</p>
                        <p class="text-3xl font-bold text-indigo-600"><?php echo $totalGroups; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl text-indigo-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Alunos</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $totalStudents; ?></p>
                    </div>
                    <i class="fas fa-user-graduate text-4xl text-green-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Atividades</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $totalActivities; ?></p>
                    </div>
                    <i class="fas fa-dumbbell text-4xl text-blue-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Desempenho Médio</p>
                        <p class="text-3xl font-bold text-orange-600"><?php echo round($averageScore, 1); ?>%</p>
                    </div>
                    <i class="fas fa-chart-line text-4xl text-orange-200"></i>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Top Alunos -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-star mr-2 text-yellow-500"></i>Top 5 Alunos
                </h2>
                <div class="space-y-3">
                    <?php if (empty($topStudents)): ?>
                        <p class="text-gray-600 text-center py-4">Sem dados</p>
                    <?php else: ?>
                        <?php foreach ($topStudents as $index => $student): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-lg font-bold text-indigo-600 mr-3">#<?php echo $index + 1; ?></span>
                                    <span class="font-semibold text-gray-800"><?php echo sanitize($student['name']); ?></span>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                    <?php echo round($student['avg_score'], 1); ?>%
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Grupos com mais alunos -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-bar mr-2 text-blue-500"></i>Grupos por Alunos
                </h2>
                <div class="space-y-3">
                    <?php if (empty($groupsStats)): ?>
                        <p class="text-gray-600 text-center py-4">Sem dados</p>
                    <?php else: ?>
                        <?php foreach ($groupsStats as $group): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="font-semibold text-gray-800"><?php echo sanitize($group['name']); ?></span>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                    <?php echo $group['total_students']; ?> alunos
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gráficos podem ser adicionados aqui com Chart.js
    </script>
</body>
</html>
