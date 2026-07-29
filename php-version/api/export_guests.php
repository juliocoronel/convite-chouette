<?php
/**
 * CHOUETTE - Exportar Convidados (CSV)
 * 
 * GET /api/export_guests.php
 * Gera um arquivo CSV com todos os convidados.
 * Requer autenticação.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Autenticação via sessão
requireAuth();

try {
    $pdo = getConnection();
    $stmt = $pdo->query('SELECT name, phone, guests_count, notes, status, confirmed_at FROM guests ORDER BY confirmed_at DESC');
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
    fputcsv($output, ['Nome', 'Telefone', 'Total Pessoas', 'Status', 'Data Confirmação', 'Observações']);

    // Dados
    foreach ($guests as $g) {
        $data = new DateTime($g['confirmed_at']);
        fputcsv($output, [
            $g['name'],
            $g['phone'] ?? '',
            $g['guests_count'], // Já é o total (convidado + acompanhantes)
            $g['status'] ?? 'confirmed',
            $data->format('d/m/Y H:i'),
            $g['notes'] ?? '',
        ]);
    }

    fclose($output);
    exit;

} catch (Exception $e) {
    error_log('CHOUETTE Export Error: ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Erro ao exportar dados.']);
    exit;
}
