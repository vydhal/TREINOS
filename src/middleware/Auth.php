<?php

class Auth {
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /app/login.php');
            exit();
        }
        
        return true;
    }

    public static function checkRole($allowedRoles) {
        self::check();
        
        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }
        
        if (!in_array($_SESSION['user_role'], $allowedRoles)) {
            header('Location: /app/login.php?error=unauthorized');
            exit();
        }
        
        return true;
    }

    public static function checkTenant($tenantId = null) {
        self::check();
        
        // Superadmin pode acessar qualquer tenant
        if ($_SESSION['user_role'] === 'superadmin') {
            return true;
        }
        
        // Outros usuários só podem acessar seu próprio tenant
        if ($tenantId && $_SESSION['tenant_id'] != $tenantId) {
            header('Location: /app/login.php?error=unauthorized');
            exit();
        }
        
        return true;
    }

    public static function user() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_name'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'role' => $_SESSION['user_role'] ?? null,
            'tenant_id' => $_SESSION['tenant_id'] ?? null,
            'photo' => $_SESSION['user_photo'] ?? null
        ];
    }

    public static function login($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['tenant_id'] = $user['tenant_id'];
        $_SESSION['user_photo'] = $user['photo'];
        
        // Regenerar ID da sessão para segurança
        session_regenerate_id(true);
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        session_destroy();
        header('Location: /app/login.php');
        exit();
    }

    public static function redirectToDashboard() {
        $role = $_SESSION['user_role'] ?? null;
        
        switch ($role) {
            case 'superadmin':
                header('Location: /app/superadmin/dashboard.php');
                break;
            case 'admin':
                header('Location: /app/admin/dashboard.php');
                break;
            case 'professor':
                header('Location: /app/professor/dashboard.php');
                break;
            case 'aluno':
                header('Location: /app/aluno/dashboard.php');
                break;
            default:
                header('Location: /app/login.php');
        }
        exit();
    }
}
