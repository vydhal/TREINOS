<?php
session_start();

// Se já estiver logado, redirecionar
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../src/middleware/Auth.php';
    Auth::redirectToDashboard();
}

require_once __DIR__ . '/../src/classes/User.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = new User();
    $result = $user->authenticate($email, $password);

    if ($result['success']) {
        require_once __DIR__ . '/../src/middleware/Auth.php';
        Auth::login($result['user']);
        Auth::redirectToDashboard();
    } else {
        $error_message = $result['message'];
    }
}

// Mensagens de erro da URL
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'unauthorized':
            $error_message = 'Você não tem permissão para acessar esta página.';
            break;
        case 'session_expired':
            $error_message = 'Sua sessão expirou. Faça login novamente.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Esportes</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo e Título -->
        <div class="text-center mb-8">
            <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-running text-4xl text-indigo-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Sistema de Esportes</h1>
            <p class="text-indigo-100">Faça login para acessar o sistema</p>
        </div>

        <!-- Card de Login -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <?php if ($error_message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-indigo-600"></i>E-mail
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="seu@email.com"
                        autocomplete="email"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-indigo-600"></i>Senha
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="••••••••"
                        autocomplete="current-password"
                    >
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                >
                    <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="/" class="text-sm text-indigo-600 hover:text-indigo-800 transition">
                    <i class="fas fa-arrow-left mr-1"></i>Voltar para o site
                </a>
            </div>
        </div>

        <!-- Informações de Acesso (apenas para demonstração) -->
        <div class="mt-6 bg-white bg-opacity-20 backdrop-blur-lg rounded-lg p-4 text-white text-sm">
            <p class="font-semibold mb-2"><i class="fas fa-info-circle mr-2"></i>Acessos de Demonstração:</p>
            <ul class="space-y-1 text-xs">
                <li><strong>Superadmin:</strong> superadmin@sistema.com / admin123</li>
                <li><strong>Admin:</strong> Criar via Superadmin</li>
                <li><strong>Professor:</strong> Criar via Admin</li>
                <li><strong>Aluno:</strong> Criar via Professor</li>
            </ul>
        </div>
    </div>
</body>
</html>
