<?php
/**
 * CHOUETTE API - POST /api/save_config.php
 * 
 * Salva as configurações do convite.
 * O número de WhatsApp de confirmação é protegido e não pode ser alterado via API.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !is_array($input)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados inválidos.']);
        exit;
    }

    // Proteger número de WhatsApp fixo
    unset($input['whatsappConfirmationNumber']);

    $updated = 0;
    foreach ($input as $key => $value) {
        if (updateConfig($key, $value)) {
            $updated++;
        }
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => "{$updated} configurações atualizadas com sucesso!",
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno: ' . $e->getMessage(),
    ]);
}
