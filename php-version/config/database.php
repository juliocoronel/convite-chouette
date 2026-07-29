<?php
/**
 * CHOUETTE - Configuração do Banco de Dados
 * 
 * Conexão PDO com MySQL.
 * Credenciais carregadas de arquivo .env ou constantes definidas
 */

// Carregar .env se existir (sem usar putenv)
$envFile = dirname(__DIR__) . '/.env';
$envVars = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), '"\'');
        $envVars[$key] = $value;
        // Usar $_ENV em vez de putenv
        $_ENV[$key] = $value;
    }
}

// Helper para obter variável de ambiente
function env($key, $default = null) {
    // Verificar $_ENV, depois getenv, depois fallback
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    if (getenv($key) !== false && getenv($key) !== '') {
        return getenv($key);
    }
    return $default;
}

// === CREDENCIAIS DO BANCO ===
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'chouette_db'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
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
                    throw $e;
                }
            } else {
                throw $e;
            }
        }
    }

    return $pdo;
}
