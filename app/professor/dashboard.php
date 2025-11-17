<?php
require_once __DIR__ . '/../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../src/classes/Database.php';
require_once __DIR__ . '/../../src/classes/Tenant.php';
require_once __DIR__ . '/../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$tenantClass = new Tenant();

$tenantId = $user['tenant_id'];
$professorId = $user['id'];
$tenant = $tenantClass->getById($tenantId);
$colors = getTenantColors($tenantId);

// Estatísticas do professor
// Total de alunos (via grupos)
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT sg.student_id) 
    FROM student_groups sg
    JOIN groups g ON sg.group_id = g.id
    WHERE g.professor_id = ?
");
$stmt->execute([$professorId]);
$totalStudents = $stmt->fetchColumn();

// Total de grupos
$stmt = $pdo->prepare("SELECT COUNT(*) FROM groups WHERE professor_id = ?");
$stmt->execute([$professorId]);
$totalGroups = $stmt->fetchColumn();

// Total de planos de atividades
$stmt = $pdo->prepare("SELECT COUNT(*) FROM activity_plans WHERE professor_id = ?");
$stmt->execute([$professorId]);
$totalPlans = $stmt->fetchColumn();

// Total de eventos
$stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE professor_id = ?");
$stmt->execute([$professorId]);
$totalEvents = $stmt->fetchColumn();

// Próximos eventos
$stmt = $pdo->prepare("
    SELECT * FROM events 
    WHERE professor_id = ? AND date >= date('now', 'localtime')
    ORDER BY date ASC
    LIMIT 5
");
$stmt->execute([$professorId]);
$upcomingEvents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: <?php echo $colors['primary']; ?>;
            --secondary-color: <?php echo $colors['secondary']; ?>;
        }
        .bg-primary { background-color: var(--primary-color) !important; }
        .text-primary { color: var(--primary-color) !important; }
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
                    <span class="ml-4 px-3 py-1 bg-white bg-opacity-20 rounded-full text-xs font-semibold">PROFESSOR</span>
                </div>
                <div class="flex items-center space-x-4">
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
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Olá, <?php echo sanitize($user['name']); ?>!</h1>
            <p class="text-gray-600">Bem-vindo ao seu painel de controle</p>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Meus Alunos</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalStudents; ?></p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-users text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Grupos/Turmas</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalGroups; ?></p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-users-cog text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Planos de Atividades</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalPlans; ?></p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-dumbbell text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Eventos</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalEvents; ?></p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-full">
                        <i class="fas fa-calendar-alt text-2xl text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu de Ações Rápidas -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="/app/professor/students/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="text-center">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Alunos</h3>
                    <p class="text-gray-600 text-sm">Gerenciar alunos</p>
                </div>
            </a>

            <a href="/app/professor/groups/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="text-center">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users-cog text-3xl text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Grupos</h3>
                    <p class="text-gray-600 text-sm">Gerenciar turmas</p>
                </div>
            </a>

            <a href="/app/professor/activities/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="text-center">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-dumbbell text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Atividades</h3>
                    <p class="text-gray-600 text-sm">Criar planos</p>
                </div>
            </a>

            <a href="/app/professor/events/list.php" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="text-center">
                    <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar-alt text-3xl text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Eventos</h3>
                    <p class="text-gray-600 text-sm">Gerenciar eventos</p>
                </div>
            </a>
        </div>

        <!-- Próximos Eventos -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-calendar-check text-primary mr-2"></i>Próximos Eventos
            </h3>
            <?php if (empty($upcomingEvents)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                    <p>Nenhum evento programado</p>
                    <a href="/app/professor/events/create.php" class="inline-block mt-4 text-primary hover:underline">
                        <i class="fas fa-plus mr-1"></i>Criar primeiro evento
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($upcomingEvents as $event): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center">
                                <div class="bg-primary text-white w-12 h-12 rounded-lg flex flex-col items-center justify-center mr-4">
                                    <span class="text-xs"><?php echo date('M', strtotime($event['date'])); ?></span>
                                    <span class="text-lg font-bold"><?php echo date('d', strtotime($event['date'])); ?></span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800"><?php echo sanitize($event['name']); ?></h4>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-1"></i><?php echo sanitize($event['location']); ?>
                                    </p>
                                </div>
                            </div>
                            <a href="/app/professor/events/view.php?id=<?php echo $event['id']; ?>" class="text-primary hover:text-blue-800">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 text-center">
                    <a href="/app/professor/events/list.php" class="text-primary hover:underline">
                        Ver todos os eventos <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
