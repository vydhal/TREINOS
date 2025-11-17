<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('superadmin');

require_once __DIR__ . '/../../../src/classes/Tenant.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$tenantClass = new Tenant();

$id = $_GET['id'] ?? 0;
$tenant = $tenantClass->getById($id);

if (!$tenant) {
    header('Location: /app/superadmin/tenants/list.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $subdomain = trim($_POST['subdomain'] ?? '');
    $primary_color = $_POST['primary_color'] ?? $tenant['primary_color'];
    $secondary_color = $_POST['secondary_color'] ?? $tenant['secondary_color'];
    $status = $_POST['status'] ?? $tenant['status'];
    
    if (empty($name)) {
        $error = 'O nome da secretaria é obrigatório';
    } else {
        $data = [
            'name' => $name,
            'subdomain' => $subdomain ?: null,
            'primary_color' => $primary_color,
            'secondary_color' => $secondary_color,
            'status' => $status
        ];
        
        // Upload de logo se fornecido
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            // Deletar logo anterior se existir
            if ($tenant['logo']) {
                deleteFile($tenant['logo']);
            }
            
            $upload = uploadFile($_FILES['logo'], 'logos');
            if ($upload['success']) {
                $data['logo'] = $upload['path'];
            }
        }
        
        if ($tenantClass->update($id, $data)) {
            header('Location: /app/superadmin/tenants/list.php?success=updated');
            exit();
        } else {
            $error = 'Erro ao atualizar secretaria';
        }
    }
}

// Recarregar dados atualizados
$tenant = $tenantClass->getById($id);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Secretaria - Superadmin</title>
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
            <a href="/app/superadmin/tenants/list.php" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar para lista
            </a>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Editar Secretaria</h1>
            <p class="text-gray-600">Atualize as informações da secretaria</p>
        </div>

        <?php if ($error): ?>
            <?php echo errorMessage($error); ?>
        <?php endif; ?>

        <!-- Formulário -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-building mr-2 text-indigo-600"></i>Nome da Secretaria *
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Ex: Secretaria de Esportes e Lazer"
                        value="<?php echo sanitize($tenant['name']); ?>"
                    >
                </div>

                <!-- Subdomínio -->
                <div>
                    <label for="subdomain" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-link mr-2 text-indigo-600"></i>Subdomínio (opcional)
                    </label>
                    <input 
                        type="text" 
                        id="subdomain" 
                        name="subdomain"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Ex: saopaulo"
                        value="<?php echo sanitize($tenant['subdomain'] ?? ''); ?>"
                    >
                </div>

                <!-- Logo Atual -->
                <?php if ($tenant['logo']): ?>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-image mr-2 text-indigo-600"></i>Logo Atual
                        </label>
                        <div class="flex items-center space-x-4">
                            <img src="<?php echo sanitize($tenant['logo']); ?>" alt="Logo" class="h-20 w-20 object-contain bg-gray-100 rounded-lg p-2">
                            <button type="button" onclick="document.getElementById('logoInput').click()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                                <i class="fas fa-upload mr-2"></i>Alterar Logo
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div>
                        <label for="logo" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-image mr-2 text-indigo-600"></i>Logo
                        </label>
                        <input 
                            type="file" 
                            id="logo" 
                            name="logo"
                            accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                <?php endif; ?>

                <!-- Logo Input Hidden -->
                <input type="file" id="logoInput" name="logo" accept="image/*" class="hidden">

                <!-- Cores -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="primary_color" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-palette mr-2 text-indigo-600"></i>Cor Primária
                        </label>
                        <div class="flex items-center space-x-3">
                            <input 
                                type="color" 
                                id="primary_color" 
                                name="primary_color"
                                value="<?php echo sanitize($tenant['primary_color']); ?>"
                                class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer"
                            >
                            <input 
                                type="text" 
                                id="primary_color_text" 
                                value="<?php echo sanitize($tenant['primary_color']); ?>"
                                readonly
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="secondary_color" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-palette mr-2 text-green-600"></i>Cor Secundária
                        </label>
                        <div class="flex items-center space-x-3">
                            <input 
                                type="color" 
                                id="secondary_color" 
                                name="secondary_color"
                                value="<?php echo sanitize($tenant['secondary_color']); ?>"
                                class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer"
                            >
                            <input 
                                type="text" 
                                id="secondary_color_text" 
                                value="<?php echo sanitize($tenant['secondary_color']); ?>"
                                readonly
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                            >
                        </div>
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
                        <option value="active" <?php echo $tenant['status'] === 'active' ? 'selected' : ''; ?>>Ativa</option>
                        <option value="inactive" <?php echo $tenant['status'] === 'inactive' ? 'selected' : ''; ?>>Inativa</option>
                        <option value="suspended" <?php echo $tenant['status'] === 'suspended' ? 'selected' : ''; ?>>Suspensa</option>
                    </select>
                </div>

                <!-- Botões -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/app/superadmin/tenants/list.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Atualizar Secretaria
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sincronizar cor com campo de texto
        document.getElementById('primary_color').addEventListener('input', function() {
            document.getElementById('primary_color_text').value = this.value.toUpperCase();
        });
        document.getElementById('secondary_color').addEventListener('input', function() {
            document.getElementById('secondary_color_text').value = this.value.toUpperCase();
        });
    </script>
</body>
</html>
