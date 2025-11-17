<?php

/**
 * Sanitiza string para evitar XSS
 */
function sanitize($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Formata data para exibição
 */
function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '';
    $dt = new DateTime($date);
    return $dt->format($format);
}

/**
 * Formata data e hora para exibição
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (!$datetime) return '';
    $dt = new DateTime($datetime);
    return $dt->format($format);
}

/**
 * Gera slug a partir de string
 */
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Upload de arquivo
 */
function uploadFile($file, $directory, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif']) {
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Nenhum arquivo enviado'];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipo de arquivo não permitido'];
    }

    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Arquivo muito grande (máximo 5MB)'];
    }

    $filename = md5(uniqid(rand(), true)) . '.' . $extension;
    $uploadPath = __DIR__ . '/../../uploads/' . $directory . '/';
    
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadPath . $filename)) {
        return ['success' => true, 'filename' => $filename, 'path' => '/uploads/' . $directory . '/' . $filename];
    }

    return ['success' => false, 'message' => 'Erro ao fazer upload'];
}

/**
 * Deleta arquivo
 */
function deleteFile($path) {
    $fullPath = __DIR__ . '/../../' . ltrim($path, '/');
    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }
    return false;
}

/**
 * Gera token CSRF
 */
function generateCSRFToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valida token CSRF
 */
function validateCSRFToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Retorna cores do tenant ou padrão
 */
function getTenantColors($tenantId = null) {
    if (!$tenantId) {
        return [
            'primary' => '#3B82F6',
            'secondary' => '#10B981'
        ];
    }

    require_once __DIR__ . '/../classes/Tenant.php';
    $tenant = new Tenant();
    $data = $tenant->getById($tenantId);
    
    return [
        'primary' => $data['primary_color'] ?? '#3B82F6',
        'secondary' => $data['secondary_color'] ?? '#10B981'
    ];
}

/**
 * Retorna logo do tenant ou padrão
 */
function getTenantLogo($tenantId = null) {
    if (!$tenantId) {
        return '/assets/images/default-logo.png';
    }

    require_once __DIR__ . '/../classes/Tenant.php';
    $tenant = new Tenant();
    $data = $tenant->getById($tenantId);
    
    return $data['logo'] ?? '/assets/images/default-logo.png';
}

/**
 * Valida email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Gera senha aleatória
 */
function generatePassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $password;
}

/**
 * Retorna mensagem de erro formatada
 */
function errorMessage($message) {
    return '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">' . sanitize($message) . '</div>';
}

/**
 * Retorna mensagem de sucesso formatada
 */
function successMessage($message) {
    return '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">' . sanitize($message) . '</div>';
}

/**
 * Retorna dias da semana em português
 */
function getDaysOfWeek() {
    return [
        'monday' => 'Segunda-feira',
        'tuesday' => 'Terça-feira',
        'wednesday' => 'Quarta-feira',
        'thursday' => 'Quinta-feira',
        'friday' => 'Sexta-feira',
        'saturday' => 'Sábado',
        'sunday' => 'Domingo'
    ];
}

/**
 * Retorna meses em português
 */
function getMonths() {
    return [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];
}

/**
 * Paginação
 */
function paginate($total, $perPage, $currentPage) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}
