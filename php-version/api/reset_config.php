<?php
/**
 * CHOUETTE API - POST /api/reset_config.php
 * 
 * Reseta todas as configurações para os valores padrão.
 * Requer autenticação.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

sendCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

requireAuth();
requireCsrf();

try {
    if (resetConfig()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Configurações resetadas para o padrão!',
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao resetar configurações.',
        ]);
    }
} catch (Exception $e) {
    error_log('CHOUETTE API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor.',
    ]);
}
