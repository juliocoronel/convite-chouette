<?php
/**
 * CHOUETTE API - GET /api/get_config.php
 * 
 * Retorna todas as configurações do convite em JSON.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

try {
    $config = getAllConfig();

    if (empty($config)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Nenhuma configuração encontrada. Execute o schema.sql primeiro.',
        ]);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data'    => $config,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno: ' . $e->getMessage(),
    ]);
}
