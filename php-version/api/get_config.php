<?php
/**
 * CHOUETTE API - GET /api/get_config.php
 * 
 * Retorna todas as configurações do convite em JSON.
 * Endpoint público (para a página do convite).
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

try {
    $config = getFullConfig();

    // Remover dados sensíveis
    unset($config['adminPassword']);

    if (empty($config)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Configurações não encontradas.',
        ]);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data'    => $config,
    ]);
} catch (Exception $e) {
    error_log('CHOUETTE API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor.',
    ]);
}
