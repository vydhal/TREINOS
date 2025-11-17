<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];

$id = $_GET['id'] ?? 0;

// Verificar se a avaliação pertence ao professor
$stmt = $pdo->prepare("
    SELECT p.* FROM progress p
    JOIN activities a ON p.activity_id = a.id
    JOIN groups g ON a.group_id = g.id
    WHERE p.id = ? AND g.professor_id = ?
");
$stmt->execute([$id, $professorId]);
$assessment = $stmt->fetch();

if (!$assessment) {
    header('Location: /app/professor/assessments/list.php');
    exit();
}

// Buscar alunos e atividades
$stmt = $pdo->prepare("
    SELECT DISTINCT u.* FROM users u
    JOIN student_groups sg ON u.id = sg.student_id
    JOIN groups g ON sg.group_id = g.id
    WHERE g.professor_id = ?
    ORDER BY u.name ASC
");
$stmt->execute([$professorId]);
$students = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT a.* FROM activities a
    JOIN groups g ON a.group_id = g.id
    WHERE g.professor_id = ?
    ORDER BY a.title ASC
");
$stmt->execute([$professorId]);
$activities = $stmt->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? null;
    $activity_id = $_POST['activity_id'] ?? null;
    $score = $_POST['score'] ?? null;
    $notes = trim($_POST['notes'] ?? '');
    $date = $_POST['date'] ?? date('Y-m-d');
    
    if (empty($student_id)) {
        $error = 'Selecione um aluno';
    } elseif (empty($activity_id)) {
        $error = 'Selecione uma atividade';
    } elseif ($score === '' || $score < 0 || $score > 100) {
        $error = 'O desempenho deve estar entre 0 e 100';
    } else {
        $stmt = $pdo->prepare("UPDATE progress SET student_id = ?, activity_id = ?, score = ?, notes = ?, date = ? WHERE id = ?");
        if ($stmt->execute([$student_id, $activity_id, $score, $notes, $date, $id])) {
            header('Location: /app/professor/assessments/list.php?success=updated');
            exit();
        } else {
            $error = 'Erro ao atualizar avaliação';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Avaliação - Professor</title>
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

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <a href="/app/professor/assessments/list.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Editar Avaliação</h1>
        </div>

        <?php if ($error): echo errorMessage($error); endif; ?>

        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Aluno *
                    </label>
                    <select name="student_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecione um aluno</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['id']; ?>" <?php echo $student['id'] == $assessment['student_id'] ? 'selected' : ''; ?>><?php echo sanitize($student['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dumbbell mr-2"></i>Atividade *
                    </label>
                    <select name="activity_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecione uma atividade</option>
                        <?php foreach ($activities as $activity): ?>
                            <option value="<?php echo $activity['id']; ?>" <?php echo $activity['id'] == $assessment['activity_id'] ? 'selected' : ''; ?>><?php echo sanitize($activity['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-percentage mr-2"></i>Desempenho (0-100) *
                        </label>
                        <input type="number" name="score" min="0" max="100" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="<?php echo $assessment['score']; ?>">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Data
                        </label>
                        <input type="date" name="date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="<?php echo $assessment['date']; ?>">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Observações
                    </label>
                    <textarea name="notes" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" rows="4"><?php echo sanitize($assessment['notes'] ?? ''); ?></textarea>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/app/professor/assessments/list.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Atualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
