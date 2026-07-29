<?php
/**
 * CHOUETTE - Configurações do Aplicativo
 */

// Caminho base do projeto
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost:8000');

// Ambiente
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Configuração de erros (desative em produção)
if (APP_ENV === 'production') {
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/php_errors.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Carregar configurações padrão
$APP_DEFAULTS = require __DIR__ . '/defaults.php';

function getDefaultConfig(): array {
    global $APP_DEFAULTS;
    return $APP_DEFAULTS;
}

/**
 * Retorna o valor de uma configuração do banco.
 */
function getConfig(string $key): ?string {
    try {
        $pdo  = getConnection();
        $stmt = $pdo->prepare('SELECT config_value FROM invitation_configs WHERE config_key = :key');
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();
        return $row ? $row['config_value'] : null;
    } catch (PDOException $e) {
        error_log('Erro ao buscar config: ' . $e->getMessage());
        return null;
    }
}

/**
 * Retorna TODAS as configurações como array associativo.
 */
function getAllConfig(): array {
    try {
        $pdo  = getConnection();
        $stmt = $pdo->query('SELECT config_key, config_value FROM invitation_configs');
        $rows = $stmt->fetchAll();

        $config = [];
        foreach ($rows as $row) {
            $config[$row['config_key']] = $row['config_value'];
        }
        return $config;
    } catch (PDOException $e) {
        error_log('Erro ao buscar configs: ' . $e->getMessage());
        return [];
    }
}

/**
 * Retorna config completa (banco + defaults para campos faltantes).
 */
function getFullConfig(): array {
    $defaults = getDefaultConfig();
    $dbConfig = getAllConfig();
    return array_merge($defaults, $dbConfig);
}

/**
 * Atualiza uma configuração no banco.
 */
function updateConfig(string $key, string $value): bool {
    try {
        $pdo  = getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO invitation_configs (config_key, config_value) 
             VALUES (:key, :value) 
             ON DUPLICATE KEY UPDATE config_value = :value2'
        );
        return $stmt->execute([
            ':key'   => $key,
            ':value' => $value,
            ':value2' => $value,
        ]);
    } catch (PDOException $e) {
        error_log('Erro ao atualizar config: ' . $e->getMessage());
        return false;
    }
}

/**
 * Reseta todas as configurações para os valores padrão.
 */
function resetConfig(): bool {
    try {
        $pdo = getConnection();
        $defaults = getDefaultConfig();

        // Hash da senha padrão
        if (!str_starts_with($defaults['adminPassword'], '$2y$')) {
            $defaults['adminPassword'] = password_hash($defaults['adminPassword'], PASSWORD_DEFAULT);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO invitation_configs (config_key, config_value) 
             VALUES (:key, :value) 
             ON DUPLICATE KEY UPDATE config_value = :value2'
        );

        foreach ($defaults as $key => $value) {
            $stmt->execute([
                ':key'   => $key,
                ':value' => $value,
                ':value2' => $value,
            ]);
        }

        return true;
    } catch (PDOException $e) {
        error_log('Erro ao resetar configs: ' . $e->getMessage());
        return false;
    }
}
