<?php
/**
 * CHOUETTE API - POST /api/save_config.php
 * 
 * Salva as configurações do convite.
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
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !is_array($input)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados inválidos.']);
        exit;
    }

    // Campos protegidos (não podem ser alterados via API)
    unset($input['whatsappConfirmationNumber']);
    unset($input['adminPassword']);

    $updated = 0;
    foreach ($input as $key => $value) {
        // Validar e sanitizar
        $key = sanitizeInput($key, 50);
        $value = sanitizeInput($value, 5000);
        
        if (!empty($key)) {
            if (updateConfig($key, $value)) {
                $updated++;
            }
        }
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => "{$updated} configurações atualizadas com sucesso!",
    ]);
} catch (Exception $e) {
    error_log('CHOUETTE API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor.',
    ]);
}
