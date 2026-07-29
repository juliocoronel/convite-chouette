<?php
/**
 * CHOUETTE API - /api/guests.php
 * 
 * GET    - Lista todos os convidados confirmados
 * POST   - Confirma presença de um novo convidado
 * DELETE - Remove um convidado (opcional)
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

try {
    $pdo = getConnection();

    switch ($_SERVER['REQUEST_METHOD']) {

        // -------------------------------------------------
        // GET - Listar convidados
        // -------------------------------------------------
        case 'GET':
            $stmt = $pdo->query('SELECT id, name, phone, guests_count, notes, confirmed_at FROM guests ORDER BY confirmed_at DESC');
            $guests = $stmt->fetchAll();

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data'    => $guests,
                'total'   => count($guests),
            ]);
            break;

        // -------------------------------------------------
        // POST - Confirmar presença
        // -------------------------------------------------
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);

            if (!$input || empty($input['name'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nome é obrigatório.']);
                exit;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO guests (name, phone, guests_count, notes) VALUES (:name, :phone, :guests_count, :notes)'
            );
            $stmt->execute([
                ':name'         => $input['name'],
                ':phone'        => $input['phone'] ?? '',
                ':guests_count' => $input['guests_count'] ?? 1,
                ':notes'        => $input['notes'] ?? '',
            ]);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Presença confirmada com sucesso!',
                'id'      => $pdo->lastInsertId(),
            ]);
            break;

        // -------------------------------------------------
        // DELETE - Remover confirmação
        // -------------------------------------------------
        case 'DELETE':
            parse_str(file_get_contents('php://input'), $deleteData);
            $id = $deleteData['id'] ?? $_GET['id'] ?? null;

            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID é obrigatório.']);
                exit;
            }

            $stmt = $pdo->prepare('DELETE FROM guests WHERE id = :id');
            $stmt->execute([':id' => $id]);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Confirmação removida.',
            ]);
            break;

        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno: ' . $e->getMessage(),
    ]);
}
