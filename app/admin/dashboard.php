<?php
require_once __DIR__ . '/../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../src/classes/Database.php';
require_once __DIR__ . '/../../src/classes/Tenant.php';
require_once __DIR__ . '/../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$tenantClass = new Tenant();

$tenantId = $user['tenant_id'];
$tenant = $tenantClass->getById($tenantId);
$colors = getTenantColors($tenantId);

// Estatísticas
$stats = $tenantClass->getStats($tenantId);

// Atividades do mês
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM activity_plans 
    WHERE tenant_id = ? 
    AND strftime('%Y-%m', created_at) = strftime('%Y-%m', 'now', 'localtime')
");
$stmt->execute([$tenantId]);
$stats['activities_month'] = $stmt->fetchColumn();

// Eventos futuros
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM events 
    WHERE tenant_id = ? AND date >= date('now', 'localtime')
");
$stmt->execute([$tenantId]);
$stats['upcoming_events'] = $stmt->fetchColumn();

// Dados para gráficos
// 1. Alunos por modalidade
$stmt = $pdo->prepare("
    SELECT s.name, COUNT(DISTINCT sg.student_id) as total
    FROM sports s
    LEFT JOIN groups g ON s.id = g.sport_id
    LEFT JOIN student_groups sg ON g.id = sg.group_id
    WHERE s.tenant_id = ?
    GROUP BY s.id
    ORDER BY total DESC
    LIMIT 10
");
$stmt->execute([$tenantId]);
$sportData = $stmt->fetchAll();

// 2. Evolução de alunos (últimos 6 meses)
$stmt = $pdo->prepare("
    SELECT strftime('%Y-%m', created_at) as month, COUNT(*) as total
    FROM users
    WHERE tenant_id = ? AND role = 'aluno'
    AND created_at >= date('now', '-6 months', 'localtime')
    GROUP BY month
    ORDER BY month
");
$stmt->execute([$tenantId]);
$evolutionData = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        :root {
            --primary-color: <?php echo $colors['primary']; ?>;
            --secondary-color: <?php echo $colors['secondary']; ?>;
        }
        .bg-primary { background-color: var(--primary-color) !important; }
        .text-primary { color: var(--primary-color) !important; }
        .border-primary { border-color: var(--primary-color) !important; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <?php if ($tenant['logo']): ?>
                        <img src="<?php echo sanitize($tenant['logo']); ?>" alt="Logo" class="h-10 w-10 mr-3 bg-white rounded-full p-1">
                    <?php else: ?>
                        <i class="fas fa-running text-2xl mr-3"></i>
                    <?php endif; ?>
                    <span class="text-xl font-bold"><?php echo sanitize($tenant['name']); ?></span>
                    <span class="ml-4 px-3 py-1 bg-white bg-opacity-20 rounded-full text-xs font-semibold">ADMIN</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/app/admin/settings/branding.php" class="hover:bg-white hover:bg-opacity-10 px-3 py-2 rounded transition">
                        <i class="fas fa-cog"></i>
                    </a>
                    <span class="text-sm"><?php echo sanitize($user['name']); ?></span>
                    <a href="/app/logout.php" class="bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Administrativo</h1>
            <p class="text-gray-600">Visão geral e métricas da secretaria</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-primary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Professores</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['professors']; ?></p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-chalkboard-teacher text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Alunos Ativos</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['students']; ?></p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-users text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Modalidades</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['sports']; ?></p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-running text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Grupos/Turmas</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['groups']; ?></p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-full">
                        <i class="fas fa-users-cog text-2xl text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu de Ações Rápidas -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <a href="/app/admin/professors/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-4 rounded-full mr-4">
                        <i class="fas fa-chalkboard-teacher text-3xl text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Professores</h3>
                        <p class="text-gray-600 text-sm">Gerenciar professores</p>
                    </div>
                </div>
            </a>

            <a href="/app/admin/sports/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-4 rounded-full mr-4">
                        <i class="fas fa-running text-3xl text-purple-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Modalidades</h3>
                        <p class="text-gray-600 text-sm">Gerenciar esportes</p>
                    </div>
                </div>
            </a>

            <a href="/app/admin/reports/dashboard.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="bg-green-100 p-4 rounded-full mr-4">
                        <i class="fas fa-chart-bar text-3xl text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Relatórios</h3>
                        <p class="text-gray-600 text-sm">Visualizar relatórios</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Gráficos -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Gráfico de Alunos por Modalidade -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-pie text-primary mr-2"></i>Alunos por Modalidade
                </h3>
                <canvas id="sportChart"></canvas>
            </div>

            <!-- Gráfico de Evolução -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-line text-primary mr-2"></i>Evolução de Alunos (6 meses)
                </h3>
                <canvas id="evolutionChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Gráfico de Alunos por Modalidade
        const sportCtx = document.getElementById('sportChart').getContext('2d');
        new Chart(sportCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($sportData, 'name')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($sportData, 'total')); ?>,
                    backgroundColor: [
                        '<?php echo $colors['primary']; ?>',
                        '<?php echo $colors['secondary']; ?>',
                        '#F59E0B',
                        '#EF4444',
                        '#8B5CF6',
                        '#EC4899',
                        '#14B8A6',
                        '#F97316',
                        '#6366F1',
                        '#84CC16'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de Evolução
        const evolutionCtx = document.getElementById('evolutionChart').getContext('2d');
        new Chart(evolutionCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($evolutionData, 'month')); ?>,
                datasets: [{
                    label: 'Novos Alunos',
                    data: <?php echo json_encode(array_column($evolutionData, 'total')); ?>,
                    borderColor: '<?php echo $colors['primary']; ?>',
                    backgroundColor: '<?php echo $colors['primary']; ?>33',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
