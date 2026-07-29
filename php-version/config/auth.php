<?php
/**
 * CHOUETTE - Middleware de Autenticação
 * 
 * Verifica se o usuário está autenticado antes de acessar endpoints protegidos.
 */

// Configurações de sessão ANTES de iniciar
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Domínios permitidos para CORS
define('ALLOWED_ORIGIN', 'https://lumierepropaganda.com.br');

function sendCorsHeaders(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === ALLOWED_ORIGIN || $origin === 'http://localhost:8000') {
        header('Access-Control-Allow-Origin: ' . $origin);
    }
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
    header('Access-Control-Allow-Credentials: true');
}

function requireAuth(): void {
    if (!isset($_SESSION['chouette_admin'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Não autorizado.']);
        exit;
    }
}

function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function requireCsrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
    if (!validateCsrfToken($token)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Token CSRF inválido.']);
        exit;
    }
}

function getRateLimitKey(string $action): string {
    return 'rate_' . $action . '_' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function checkRateLimit(string $action, int $maxAttempts = 5, int $windowSeconds = 900): bool {
    $key = getRateLimitKey($action);
    $now = time();
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'first_attempt' => $now];
    }
    
    $data = &$_SESSION[$key];
    
    // Reset window if expired
    if ($now - $data['first_attempt'] > $windowSeconds) {
        $data = ['count' => 0, 'first_attempt' => $now];
    }
    
    $data['count']++;
    
    if ($data['count'] > $maxAttempts) {
        http_response_code(429);
        header('Content-Type: application/json; charset=utf-8');
        $retryAfter = $windowSeconds - ($now - $data['first_attempt']);
        header('Retry-After: ' . $retryAfter);
        echo json_encode([
            'success' => false, 
            'message' => "Muitas tentativas. Tente novamente em " . ceil($retryAfter / 60) . " minutos."
        ]);
        exit;
    }
    
    return true;
}

function resetRateLimit(string $action): void {
    $key = getRateLimitKey($action);
    unset($_SESSION[$key]);
}

function sanitizeInput(string $input, int $maxLen = 255): string {
    $input = trim($input);
    $input = strip_tags($input);
    return mb_substr($input, 0, $maxLen);
}
