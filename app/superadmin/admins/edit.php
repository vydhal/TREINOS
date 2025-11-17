<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/Database.php';
require_once __DIR__ . '/../../../src/classes/User.php';
require_once __DIR__ . '/../../../src/classes/Tenant.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$userClass = new User();
$tenantClass = new Tenant();

$id = $_GET['id'] ?? 0;
$admin = $userClass->getById($id);

if (!$admin || $admin['role'] !== 'admin') {
    header('Location: /app/superadmin/admins/list.php');
    exit();
}

// Buscar todas as secretarias
$tenants = $tenantClass->getAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $tenant_id = $_POST['tenant_id'] ?? null;
    $status = $_POST['status'] ?? $admin['status'];
    
    if (empty($name)) {
        $error = 'O nome é obrigatório';
    } elseif (empty($email)) {
        $error = 'O e-mail é obrigatório';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'E-mail inválido';
    } elseif (empty($tenant_id)) {
        $error = 'Selecione uma secretaria';
    } else {
        // Verificar se e-mail já existe (exceto para o próprio admin)
        $existingEmail = $userClass->getByEmail($email);
        if ($existingEmail && $existingEmail['id'] != $id) {
            $error = 'Este e-mail já está cadastrado';
        } else {
            $data = [
                'name' => $name,
                'email' => $email,
                'tenant_id' => $tenant_id,
                'status' => $status
            ];
            
            // Atualizar senha se fornecida
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $error = 'A senha deve ter no mínimo 6 caracteres';
                } elseif ($password !== $password_confirm) {
                    $error = 'As senhas não conferem';
                } else {
                    $data['password'] = $password;
                }
            }
            
            if (!$error && $userClass->update($id, $data)) {
                header('Location: /app/superadmin/admins/list.php?success=updated');
                exit();
            } elseif (!$error) {
                $error = 'Erro ao atualizar administrador';
            }
        }
    }
}

// Recarregar dados atualizados
$admin = $userClass->getById($id);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Administrador - Superadmin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/app/superadmin/dashboard.php" class="flex items-center">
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
        <!-- Header -->
        <div class="mb-8">
            <a href="/app/superadmin/admins/list.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar para lista
            </a>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Editar Administrador</h1>
            <p class="text-gray-600">Atualize as informações do administrador</p>
        </div>

        <?php if ($error): ?>
            <?php echo errorMessage($error); ?>
        <?php endif; ?>

        <!-- Formulário -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" class="space-y-6">
                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-indigo-600"></i>Nome Completo *
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Ex: João Silva"
                        value="<?php echo sanitize($admin['name']); ?>"
                    >
                </div>

                <!-- E-mail -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-indigo-600"></i>E-mail *
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Ex: joao@secretaria.com"
                        value="<?php echo sanitize($admin['email']); ?>"
                    >
                </div>

                <!-- Secretaria -->
                <div>
                    <label for="tenant_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-building mr-2 text-indigo-600"></i>Secretaria *
                    </label>
                    <select 
                        id="tenant_id" 
                        name="tenant_id" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <option value="">Selecione uma secretaria</option>
                        <?php foreach ($tenants as $tenant): ?>
                            <option value="<?php echo $tenant['id']; ?>" <?php echo $admin['tenant_id'] == $tenant['id'] ? 'selected' : ''; ?>>
                                <?php echo sanitize($tenant['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Senha -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>Nova Senha (deixe em branco para manter)
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Mínimo 6 caracteres"
                        >
                    </div>

                    <div>
                        <label for="password_confirm" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>Confirmar Senha
                        </label>
                        <input 
                            type="password" 
                            id="password_confirm" 
                            name="password_confirm"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Confirme a senha"
                        >
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-toggle-on mr-2 text-indigo-600"></i>Status
                    </label>
                    <select 
                        id="status" 
                        name="status"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <option value="active" <?php echo $admin['status'] === 'active' ? 'selected' : ''; ?>>Ativo</option>
                        <option value="inactive" <?php echo $admin['status'] === 'inactive' ? 'selected' : ''; ?>>Inativo</option>
                        <option value="suspended" <?php echo $admin['status'] === 'suspended' ? 'selected' : ''; ?>>Suspenso</option>
                    </select>
                </div>

                <!-- Botões -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/app/superadmin/admins/list.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Atualizar Administrador
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
