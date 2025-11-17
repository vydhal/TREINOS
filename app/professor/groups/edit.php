<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('professor');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$pdo = Database::getInstance()->getPdo();
$professorId = $user['id'];
$tenantId = $user['tenant_id'];

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM groups WHERE id = ? AND professor_id = ?");
$stmt->execute([$id, $professorId]);
$group = $stmt->fetch();

if (!$group) {
    header('Location: /app/professor/groups/list.php');
    exit();
}

// Buscar modalidades
$stmt = $pdo->prepare("SELECT * FROM sports WHERE tenant_id = ? ORDER BY name ASC");
$stmt->execute([$tenantId]);
$sports = $stmt->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $sport_id = $_POST['sport_id'] ?? null;
    $schedule = trim($_POST['schedule'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name)) {
        $error = 'O nome do grupo é obrigatório';
    } else {
        $stmt = $pdo->prepare("UPDATE groups SET name = ?, sport_id = ?, schedule = ?, description = ? WHERE id = ? AND professor_id = ?");
        if ($stmt->execute([$name, $sport_id, $schedule, $description, $id, $professorId])) {
            header('Location: /app/professor/groups/list.php?success=updated');
            exit();
        } else {
            $error = 'Erro ao atualizar grupo';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Grupo - Professor</title>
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
            <a href="/app/professor/groups/list.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Editar Grupo</h1>
        </div>

        <?php if ($error): echo errorMessage($error); endif; ?>

        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-users mr-2"></i>Nome do Grupo *
                    </label>
                    <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="<?php echo sanitize($group['name']); ?>">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-running mr-2"></i>Modalidade *
                    </label>
                    <select name="sport_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecione uma modalidade</option>
                        <?php foreach ($sports as $sport): ?>
                            <option value="<?php echo $sport['id']; ?>" <?php echo $sport['id'] == $group['sport_id'] ? 'selected' : ''; ?>><?php echo sanitize($sport['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-clock mr-2"></i>Horário
                    </label>
                    <input type="text" name="schedule" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="<?php echo sanitize($group['schedule'] ?? ''); ?>">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2"></i>Descrição
                    </label>
                    <textarea name="description" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" rows="4"><?php echo sanitize($group['description'] ?? ''); ?></textarea>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/app/professor/groups/list.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Atualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
