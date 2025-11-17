<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$tenantId = $user['tenant_id'];

// Estatísticas gerais
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE tenant_id = ? AND role = 'professor'");
$stmt->execute([$tenantId]);
$totalProfessors = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE tenant_id = ? AND role = 'aluno'");
$stmt->execute([$tenantId]);
$totalStudents = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM sports WHERE tenant_id = ?");
$stmt->execute([$tenantId]);
$totalSports = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM groups WHERE tenant_id = ?");
$stmt->execute([$tenantId]);
$totalGroups = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body class="bg-gray-100">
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
        <div class="mb-8">
            <a href="/app/admin/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Relatórios e Análises</h1>
            <p class="text-gray-600">Visualize métricas e estatísticas da secretaria</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Professores</p>
                        <p class="text-3xl font-bold text-indigo-600"><?php echo $totalProfessors; ?></p>
                    </div>
                    <i class="fas fa-chalkboard-teacher text-4xl text-indigo-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Alunos</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $totalStudents; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl text-green-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Modalidades</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $totalSports; ?></p>
                    </div>
                    <i class="fas fa-running text-4xl text-blue-200"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Grupos</p>
                        <p class="text-3xl font-bold text-purple-600"><?php echo $totalGroups; ?></p>
                    </div>
                    <i class="fas fa-layer-group text-4xl text-purple-200"></i>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribuição de Usuários</h3>
                <canvas id="usersChart"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Atividades por Modalidade</h3>
                <canvas id="sportsChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Gráfico de Usuários
        const usersCtx = document.getElementById('usersChart').getContext('2d');
        new Chart(usersCtx, {
            type: 'doughnut',
            data: {
                labels: ['Professores', 'Alunos'],
                datasets: [{
                    data: [<?php echo $totalProfessors; ?>, <?php echo $totalStudents; ?>],
                    backgroundColor: ['#4f46e5', '#10b981'],
                    borderColor: ['#4f46e5', '#10b981'],
                    borderWidth: 2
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

        // Gráfico de Modalidades
        const sportsCtx = document.getElementById('sportsChart').getContext('2d');
        new Chart(sportsCtx, {
            type: 'bar',
            data: {
                labels: ['Modalidades'],
                datasets: [{
                    label: 'Total',
                    data: [<?php echo $totalSports; ?>],
                    backgroundColor: '#3b82f6',
                    borderColor: '#3b82f6',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>
</html>
