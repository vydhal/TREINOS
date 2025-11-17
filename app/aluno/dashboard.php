<?php
require_once __DIR__ . '/../../src/middleware/Auth.php';
Auth::checkRole('aluno');

require_once __DIR__ . '/../../src/classes/Database.php';
require_once __DIR__ . '/../../src/classes/Tenant.php';
require_once __DIR__ . '/../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$tenantClass = new Tenant();

$tenantId = $user['tenant_id'];
$studentId = $user['id'];
$tenant = $tenantClass->getById($tenantId);
$colors = getTenantColors($tenantId);

// Atividades pendentes
$stmt = $pdo->prepare("
    SELECT ai.*, ad.date, ap.name as plan_name
    FROM activity_items ai
    JOIN activity_days ad ON ai.day_id = ad.id
    JOIN activity_plans ap ON ad.plan_id = ap.id
    JOIN plan_assignments pa ON ap.id = pa.plan_id
    WHERE pa.student_id = ? AND ai.completed = 0
    AND ad.date >= date('now', 'localtime')
    ORDER BY ad.date ASC
    LIMIT 5
");
$stmt->execute([$studentId]);
$pendingActivities = $stmt->fetchAll();

// Próximos eventos
$stmt = $pdo->prepare("
    SELECT DISTINCT e.*
    FROM events e
    LEFT JOIN event_groups eg ON e.id = eg.event_id
    LEFT JOIN student_groups sg ON eg.group_id = sg.group_id
    WHERE e.tenant_id = ? 
    AND e.date >= date('now', 'localtime')
    AND (e.visibility = 'geral' OR sg.student_id = ?)
    ORDER BY e.date ASC
    LIMIT 5
");
$stmt->execute([$tenantId, $studentId]);
$upcomingEvents = $stmt->fetchAll();

// Estatísticas
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM activity_items ai
    JOIN activity_days ad ON ai.day_id = ad.id
    JOIN activity_plans ap ON ad.plan_id = ap.id
    JOIN plan_assignments pa ON ap.id = pa.plan_id
    WHERE pa.student_id = ? AND ai.completed = 1
");
$stmt->execute([$studentId]);
$completedActivities = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM activity_items ai
    JOIN activity_days ad ON ai.day_id = ad.id
    JOIN activity_plans ap ON ad.plan_id = ap.id
    JOIN plan_assignments pa ON ap.id = pa.plan_id
    WHERE pa.student_id = ?
");
$stmt->execute([$studentId]);
$totalActivities = $stmt->fetchColumn();

$completionRate = $totalActivities > 0 ? round(($completedActivities / $totalActivities) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($tenant['name']); ?> - Meu Painel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="<?php echo $colors['primary']; ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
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
    <!-- Header Mobile -->
    <div class="bg-primary text-white shadow-lg">
        <div class="px-4 py-4">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <?php if ($tenant['logo']): ?>
                        <img src="<?php echo sanitize($tenant['logo']); ?>" alt="Logo" class="h-10 w-10 mr-3 bg-white rounded-full p-1">
                    <?php else: ?>
                        <i class="fas fa-running text-2xl mr-3"></i>
                    <?php endif; ?>
                    <div>
                        <p class="text-xs opacity-75">Olá,</p>
                        <p class="font-bold"><?php echo sanitize($user['name']); ?></p>
                    </div>
                </div>
                <button onclick="toggleMenu()" class="p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Progress Bar -->
            <div class="bg-white bg-opacity-20 rounded-full h-2 mb-2">
                <div class="bg-white rounded-full h-2 transition-all" style="width: <?php echo $completionRate; ?>%"></div>
            </div>
            <p class="text-xs text-center"><?php echo $completionRate; ?>% das atividades concluídas</p>
        </div>
    </div>

    <!-- Menu Lateral (Mobile) -->
    <div id="mobileMenu" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50" onclick="toggleMenu()">
        <div class="bg-white w-64 h-full shadow-lg" onclick="event.stopPropagation()">
            <div class="p-4 bg-primary text-white">
                <h3 class="font-bold text-lg">Menu</h3>
            </div>
            <nav class="p-4">
                <a href="/app/aluno/dashboard.php" class="block py-3 px-4 rounded-lg bg-gray-100 mb-2">
                    <i class="fas fa-home mr-3"></i>Início
                </a>
                <a href="/app/aluno/activities/list.php" class="block py-3 px-4 rounded-lg hover:bg-gray-100 mb-2">
                    <i class="fas fa-dumbbell mr-3"></i>Minhas Atividades
                </a>
                <a href="/app/aluno/events/calendar.php" class="block py-3 px-4 rounded-lg hover:bg-gray-100 mb-2">
                    <i class="fas fa-calendar-alt mr-3"></i>Eventos
                </a>
                <a href="/app/aluno/progress/view.php" class="block py-3 px-4 rounded-lg hover:bg-gray-100 mb-2">
                    <i class="fas fa-chart-line mr-3"></i>Meu Progresso
                </a>
                <a href="/app/aluno/profile/view.php" class="block py-3 px-4 rounded-lg hover:bg-gray-100 mb-2">
                    <i class="fas fa-user mr-3"></i>Perfil
                </a>
                <a href="/app/logout.php" class="block py-3 px-4 rounded-lg hover:bg-red-50 text-red-600 mb-2">
                    <i class="fas fa-sign-out-alt mr-3"></i>Sair
                </a>
            </nav>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 py-6">
        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-xs font-semibold">Concluídas</p>
                        <p class="text-2xl font-bold text-green-600 mt-1"><?php echo $completedActivities; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-check text-xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-xs font-semibold">Pendentes</p>
                        <p class="text-2xl font-bold text-orange-600 mt-1"><?php echo count($pendingActivities); ?></p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full">
                        <i class="fas fa-clock text-xl text-orange-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Atividades Pendentes -->
        <div class="bg-white rounded-xl shadow-md p-4 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800">
                    <i class="fas fa-tasks text-primary mr-2"></i>Próximas Atividades
                </h3>
                <a href="/app/aluno/activities/list.php" class="text-primary text-sm">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <?php if (empty($pendingActivities)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                    <p>Parabéns! Você está em dia!</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($pendingActivities as $activity): ?>
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0 w-12 h-12 bg-primary text-white rounded-lg flex flex-col items-center justify-center mr-3">
                                <span class="text-xs"><?php echo date('d', strtotime($activity['date'])); ?></span>
                                <span class="text-xs"><?php echo date('M', strtotime($activity['date'])); ?></span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-sm"><?php echo sanitize($activity['title']); ?></h4>
                                <p class="text-xs text-gray-600"><?php echo sanitize($activity['plan_name']); ?></p>
                                <?php if ($activity['duration']): ?>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-clock mr-1"></i><?php echo sanitize($activity['duration']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <a href="/app/aluno/activities/view.php?id=<?php echo $activity['id']; ?>" class="text-primary">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Próximos Eventos -->
        <div class="bg-white rounded-xl shadow-md p-4 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800">
                    <i class="fas fa-calendar-alt text-primary mr-2"></i>Próximos Eventos
                </h3>
                <a href="/app/aluno/events/calendar.php" class="text-primary text-sm">
                    Ver calendário <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <?php if (empty($upcomingEvents)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                    <p>Nenhum evento programado</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($upcomingEvents as $event): ?>
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                            <?php if ($event['photo']): ?>
                                <img src="<?php echo sanitize($event['photo']); ?>" alt="Evento" class="w-16 h-16 object-cover rounded-lg mr-3">
                            <?php else: ?>
                                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar-day text-2xl text-white"></i>
                                </div>
                            <?php endif; ?>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-sm"><?php echo sanitize($event['name']); ?></h4>
                                <p class="text-xs text-gray-600">
                                    <i class="fas fa-calendar mr-1"></i><?php echo formatDate($event['date']); ?>
                                </p>
                                <p class="text-xs text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-1"></i><?php echo sanitize($event['location']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Botão de Instalação PWA -->
        <div id="installPrompt" class="hidden bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl shadow-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-mobile-alt text-3xl mr-3"></i>
                    <div>
                        <h4 class="font-bold">Instalar App</h4>
                        <p class="text-xs opacity-90">Acesse mais rápido!</p>
                    </div>
                </div>
                <button onclick="installApp()" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold text-sm">
                    Instalar
                </button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg">
        <div class="grid grid-cols-4 gap-1 p-2">
            <a href="/app/aluno/dashboard.php" class="flex flex-col items-center py-2 text-primary">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-xs">Início</span>
            </a>
            <a href="/app/aluno/activities/list.php" class="flex flex-col items-center py-2 text-gray-600">
                <i class="fas fa-dumbbell text-xl mb-1"></i>
                <span class="text-xs">Atividades</span>
            </a>
            <a href="/app/aluno/events/calendar.php" class="flex flex-col items-center py-2 text-gray-600">
                <i class="fas fa-calendar-alt text-xl mb-1"></i>
                <span class="text-xs">Eventos</span>
            </a>
            <a href="/app/aluno/profile/view.php" class="flex flex-col items-center py-2 text-gray-600">
                <i class="fas fa-user text-xl mb-1"></i>
                <span class="text-xs">Perfil</span>
            </a>
        </div>
    </div>

    <!-- Espaço para bottom nav -->
    <div class="h-20"></div>

    <script>
        function toggleMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        // PWA Install
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            document.getElementById('installPrompt').classList.remove('hidden');
        });

        function installApp() {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        document.getElementById('installPrompt').classList.add('hidden');
                    }
                    deferredPrompt = null;
                });
            }
        }

        // Service Worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
                .then(reg => console.log('Service Worker registrado'))
                .catch(err => console.log('Erro no Service Worker:', err));
        }
    </script>
</body>
</html>
