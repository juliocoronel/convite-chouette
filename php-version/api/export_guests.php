<?php
/**
 * CHOUETTE - Exportar Convidados (CSV)
 * 
 * GET /api/export_guests.php
 * Gera um arquivo CSV com todos os convidados confirmados.
 * 
 * Para acessar: clique no botão "Exportar CSV" no admin
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

// Configurações de sessão ANTES de iniciar
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

// Autenticação via sessão (mesma do admin)
session_start();
if (!isset($_SESSION['chouette_admin'])) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Não autorizado.']);
    exit;
}

try {
    $pdo = getConnection();
    $stmt = $pdo->query('SELECT name, phone, guests_count, notes, confirmed_at FROM guests ORDER BY confirmed_at DESC');
    $guests = $stmt->fetchAll();

    // Nome do arquivo
    $filename = 'convidados_chouette_' . date('Y-m-d') . '.csv';

    // Headers para download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // BOM UTF-8 para Excel reconhecer acentos
    echo "\xEF\xBB\xBF";

    // Abre output como CSV
    $output = fopen('php://output', 'w');

    // Cabeçalho
    fputcsv($output, ['Nome', 'Telefone', 'Acompanhantes', 'Total Pessoas', 'Data Confirmação', 'Observações']);

    // Dados
    foreach ($guests as $g) {
        $totalPessoas = (int)$g['guests_count'] + 1; // convidado + acompanhantes
        $data = new DateTime($g['confirmed_at']);
        fputcsv($output, [
            $g['name'],
            $g['phone'],
            $g['guests_count'],
            $totalPessoas,
            $data->format('d/m/Y H:i'),
            $g['notes'] ?? '',
        ]);
    }

    fclose($output);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Erro ao exportar: ' . $e->getMessage()]);
    exit;
}
