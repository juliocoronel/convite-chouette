<?php
/**
 * CHOUETTE - Configuração do Banco de Dados
 * 
 * Conexão PDO com MySQL.
 * 
 * ⚠️ INSTRUÇÕES PARA KINGHOST:
 * 
 * 1. Acesse o painel KingHost → "Banco de Dados" → "MySQL"
 * 2. Crie um novo banco de dados (ex: lumiere_convite)
 * 3. Anote o host, usuário e senha gerados
 * 4. Preencha abaixo com esses dados
 * 
 * Dica: No KingHost, geralmente:
 *   DB_HOST = "mysql.kinghost.net" ou "localhost"
 *   DB_NAME = "lumiere_convite" (ou o nome que você escolheu)
 *   DB_USER = o usuário gerado pelo KingHost
 *   DB_PASS = a senha definida no momento da criação
 */

// === CREDENCIAIS DO BANCO (KingHost) ===
define('DB_HOST', getenv('DB_HOST') ?: 'mysql.lumierepropaganda.com.br');
define('DB_NAME', getenv('DB_NAME') ?: 'lumierepropaga07');
define('DB_USER', getenv('DB_USER') ?: 'lumierepropaga07');
define('DB_PASS', getenv('DB_PASS') ?: 'j18v30g26');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retorna uma instância PDO conectada ao banco.
 * 
 * @return PDO
 * @throws PDOException
 */
function getConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('CHOUETTE - Erro de conexão MySQL: ' . $e->getMessage());
            
            // No KingHost, alguns planos usam 'localhost' como host MySQL
            if (DB_HOST !== 'localhost') {
                try {
                    $dsnFallback = sprintf(
                        'mysql:host=%s;dbname=%s;charset=%s',
                        'localhost',
                        DB_NAME,
                        DB_CHARSET
                    );
                    $pdo = new PDO($dsnFallback, DB_USER, DB_PASS, $options);
                } catch (PDOException $fallbackErr) {
                    error_log('CHOUETTE - Fallback localhost também falhou: ' . $fallbackErr->getMessage());
                    throw $e; // Mostra o erro original
                }
            } else {
                throw $e;
            }
        }
    }

    return $pdo;
}
