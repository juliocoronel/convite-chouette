<?php
/**
 * CHOUETTE API - /api/guests.php
 * 
 * GET    - Lista todos os convidados (requer auth para dados completos)
 * POST   - Confirma presença (público)
 * PUT    - Atualiza um convidado (requer auth)
 * PATCH  - Altera status do convite (requer auth)
 * DELETE - Remove um convidado (requer auth)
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
    $pdo = getConnection();

    // Criar coluna status se não existir (auto-migration)
    $stmt = $pdo->query("SHOW COLUMNS FROM guests LIKE 'status'");
    if ($stmt->rowCount() === 0) {
        $pdo->exec("ALTER TABLE guests ADD COLUMN status VARCHAR(20) DEFAULT 'confirmed' AFTER notes");
        $pdo->exec("UPDATE guests SET status = 'confirmed' WHERE status IS NULL");
    }

    // Criar coluna checked_in se não existir
    $stmt = $pdo->query("SHOW COLUMNS FROM guests LIKE 'checked_in'");
    if ($stmt->rowCount() === 0) {
        $pdo->exec("ALTER TABLE guests ADD COLUMN checked_in TINYINT(1) DEFAULT 0 AFTER status");
    }

    switch ($_SERVER['REQUEST_METHOD']) {

        // -------------------------------------------------
        // GET - Listar convidados
        // -------------------------------------------------
        case 'GET':
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = min(100, max(1, (int)($_GET['limit'] ?? 50)));
            $offset = ($page - 1) * $limit;

            $where = [];
            $params = [];

            if (!empty($search)) {
                $where[] = '(name LIKE :search OR phone LIKE :search2)';
                $params[':search'] = "%{$search}%";
                $params[':search2'] = "%{$search}%";
            }

            if (!empty($status) && in_array($status, ['confirmed', 'cancelled'])) {
                $where[] = 'status = :status';
                $params[':status'] = $status;
            }

            $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

            // Count total
            $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM guests {$whereClause}");
            $countStmt->execute($params);
            $total = (int)$countStmt->fetch()['total'];

            // Fetch page
            $sql = "SELECT id, name, phone, guests_count, notes, status, checked_in, confirmed_at FROM guests {$whereClause} ORDER BY confirmed_at DESC LIMIT :limit OFFSET :offset";
            $stmt = $pdo->prepare($sql);
            foreach ($params as $k => $v) {
                $stmt->bindValue($k, $v);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $guests = $stmt->fetchAll();

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data'    => $guests,
                'total'   => $total,
                'page'    => $page,
                'pages'   => ceil($total / $limit),
            ]);
            break;

        // -------------------------------------------------
        // POST - Confirmar presença (público)
        // -------------------------------------------------
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);

            $name = sanitizeInput($input['name'] ?? '', 255);
            if (empty($name)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nome é obrigatório.']);
                exit;
            }

            $phone = sanitizeInput($input['phone'] ?? '', 50);
            $guestsCount = max(1, min(20, (int)($input['guests_count'] ?? 1)));
            $notes = sanitizeInput($input['notes'] ?? '', 1000);

            $stmt = $pdo->prepare(
                'INSERT INTO guests (name, phone, guests_count, notes) VALUES (:name, :phone, :guests_count, :notes)'
            );
            $stmt->execute([
                ':name'         => $name,
                ':phone'        => $phone,
                ':guests_count' => $guestsCount,
                ':notes'        => $notes,
            ]);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Presença confirmada com sucesso!',
                'id'      => $pdo->lastInsertId(),
            ]);
            break;

        // -------------------------------------------------
        // PUT - Atualizar confirmação (requer auth)
        // -------------------------------------------------
        case 'PUT':
            requireAuth();
            requireCsrf();

            $input = json_decode(file_get_contents('php://input'), true);

            if (empty($input['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID é obrigatório.']);
                exit;
            }

            $name = sanitizeInput($input['name'] ?? '', 255);
            if (empty($name)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nome é obrigatório.']);
                exit;
            }

            $phone = sanitizeInput($input['phone'] ?? '', 50);
            $guestsCount = max(1, min(20, (int)($input['guests_count'] ?? 1)));
            $notes = sanitizeInput($input['notes'] ?? '', 1000);

            $stmt = $pdo->prepare(
                'UPDATE guests SET name = :name, phone = :phone, guests_count = :guests_count, notes = :notes WHERE id = :id'
            );
            $stmt->execute([
                ':id'           => (int)$input['id'],
                ':name'         => $name,
                ':phone'        => $phone,
                ':guests_count' => $guestsCount,
                ':notes'        => $notes,
            ]);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Convidado atualizado com sucesso!',
            ]);
            break;

        // -------------------------------------------------
        // PATCH - Alterar status do convite (requer auth)
        // -------------------------------------------------
        case 'PATCH':
            requireAuth();
            requireCsrf();

            $input = json_decode(file_get_contents('php://input'), true);

            if (empty($input['id']) || empty($input['status'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID e status são obrigatórios.']);
                exit;
            }

            $allowedStatuses = ['confirmed', 'cancelled'];
            if (!in_array($input['status'], $allowedStatuses)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Status inválido.']);
                exit;
            }

            $stmt = $pdo->prepare('UPDATE guests SET status = :status WHERE id = :id');
            $stmt->execute([
                ':id'     => (int)$input['id'],
                ':status' => $input['status'],
            ]);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => $input['status'] === 'cancelled' ? 'Convite cancelado.' : 'Convite restaurado.',
            ]);
            break;

        // -------------------------------------------------
        // DELETE - Remover confirmação (requer auth)
        // -------------------------------------------------
        case 'DELETE':
            requireAuth();
            requireCsrf();

            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'] ?? $_GET['id'] ?? null;

            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID é obrigatório.']);
                exit;
            }

            $stmt = $pdo->prepare('DELETE FROM guests WHERE id = :id');
            $stmt->execute([':id' => (int)$id]);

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
    error_log('CHOUETTE API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor.',
    ]);
}
