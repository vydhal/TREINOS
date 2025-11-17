<?php
require_once __DIR__ . '/../../../src/middleware/Auth.php';
Auth::checkRole('admin');

require_once __DIR__ . '/../../../src/classes/Tenant.php';
require_once __DIR__ . '/../../../src/helpers/functions.php';

$user = Auth::user();
$tenantClass = new Tenant();
$tenantId = $user['tenant_id'];
$tenant = $tenantClass->getById($tenantId);
$colors = getTenantColors($tenantId);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $primary_color = $_POST['primary_color'] ?? $tenant['primary_color'];
    $secondary_color = $_POST['secondary_color'] ?? $tenant['secondary_color'];
    
    if (empty($name)) {
        $error = 'O nome da secretaria é obrigatório';
    } else {
        $data = [
            'name' => $name,
            'primary_color' => $primary_color,
            'secondary_color' => $secondary_color
        ];
        
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            if ($tenant['logo']) {
                deleteFile($tenant['logo']);
            }
            $upload = uploadFile($_FILES['logo'], 'logos');
            if ($upload['success']) {
                $data['logo'] = $upload['path'];
            }
        }
        
        if ($tenantClass->update($tenantId, $data)) {
            $success = 'Configurações atualizadas com sucesso!';
            $tenant = $tenantClass->getById($tenantId);
            $colors = getTenantColors($tenantId);
        } else {
            $error = 'Erro ao atualizar configurações';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações de Branding - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: <?php echo $colors['primary']; ?>;
            --secondary-color: <?php echo $colors['secondary']; ?>;
        }
        .bg-primary { background-color: var(--primary-color) !important; }
    </style>
</head>
<body class="bg-gray-100">
    <nav class="bg-primary text-white shadow-lg">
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
                    <a href="/app/logout.php" class="bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <a href="/app/admin/dashboard.php" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Personalização da Secretaria</h1>
            <p class="text-gray-600">Customize a aparência do seu sistema</p>
        </div>

        <?php if ($error): echo errorMessage($error); endif; ?>
        <?php if ($success): echo successMessage($success); endif; ?>

        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-building mr-2"></i>Nome da Secretaria
                    </label>
                    <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo sanitize($tenant['name']); ?>">
                </div>

                <?php if ($tenant['logo']): ?>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Logo Atual</label>
                        <div class="flex items-center space-x-4">
                            <img src="<?php echo sanitize($tenant['logo']); ?>" alt="Logo" class="h-20 w-20 object-contain bg-gray-100 rounded-lg p-2">
                            <input type="file" name="logo" accept="image/*" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                <?php else: ?>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                <?php endif; ?>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cor Primária</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="primary_color" value="<?php echo sanitize($tenant['primary_color']); ?>" class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer">
                            <span class="text-gray-600"><?php echo sanitize($tenant['primary_color']); ?></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cor Secundária</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="secondary_color" value="<?php echo sanitize($tenant['secondary_color']); ?>" class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer">
                            <span class="text-gray-600"><?php echo sanitize($tenant['secondary_color']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/app/admin/dashboard.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-primary text-white rounded-lg hover:opacity-90 transition">
                        <i class="fas fa-save mr-2"></i>Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
