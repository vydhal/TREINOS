<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$stmt = $pdo->prepare("
    SELECT p.*, u.name as student_name, a.title as activity_title
    FROM progress p
    JOIN users u ON p.student_id = u.id
    JOIN activities a ON p.activity_id = a.id
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
    ORDER BY p.date DESC
");
$stmt->execute([$professorId]);
$assessments = $stmt->fetchAll();

$success = isset($_GET['success']) ? 'Operação realizada com sucesso!' : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliações - Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="/app/professor/dashboard.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                    <i class="fas fa-arrow-left mr-2"></i>Voltar
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Avaliações</h1>
            </div>
            <a href="/app/professor/assessments/create.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i>Nova Avaliação
            </a>
        </div>

        <?php if ($success): echo successMessage($success); endif; ?>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <?php if (empty($assessments)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-600">Nenhuma avaliação cadastrada</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Aluno</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Atividade</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Desempenho</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Data</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($assessments as $assessment): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-800"><?php echo sanitize($assessment['student_name']); ?></td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo sanitize($assessment['activity_title']); ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            <?php echo $assessment['score'] ?? '-'; ?>%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo date('d/m/Y', strtotime($assessment['date'])); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="/app/professor/assessments/edit.php?id=<?php echo $assessment['id']; ?>" class="text-indigo-600 hover:text-indigo-800 p-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/app/professor/assessments/delete.php?id=<?php echo $assessment['id']; ?>" class="text-red-600 hover:text-red-800 p-2" onclick="return confirm('Tem certeza?')">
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
