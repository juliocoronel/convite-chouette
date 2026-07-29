<?php
/**
 * CHOUETTE - Configurações do Aplicativo
 */

// Caminho base do projeto
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost:8000');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Configuração de erros (desative em produção)
error_reporting(E_ALL);
ini_set('display_errors', '1');

/**
 * Retorna o valor de uma configuração do banco.
 *
 * @param string $key
 * @return string|null
 */
function getConfig(string $key): ?string
{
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
 *
 * @return array
 */
function getAllConfig(): array
{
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
 * Atualiza uma configuração no banco.
 *
 * @param string $key
 * @param string $value
 * @return bool
 */
function updateConfig(string $key, string $value): bool
{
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
 *
 * @return bool
 */
function resetConfig(): bool
{
    try {
        $pdo = getConnection();

        $defaults = [
            'brandName'                   => 'CHOUETTE',
            'collaboration'               => 'Óticas Rio Preto',
            'eventTitle'                  => 'Coquetel de lançamento Primavera-Verão Chouette',
            'headline'                    => 'Uma nova estação está prestes a florescer.',
            'presentationText'            => 'Venha celebrar conosco as tendências que irão marcar a nova temporada.',
            'eventDate'                   => '20/8',
            'eventDay'                    => 'Quinta-feira',
            'eventTime'                   => '19:00 horas',
            'address'                     => 'Rua XV de Novembro, 4125',
            'neighborhood'                => 'Redentora',
            'city'                        => 'São José do Rio Preto',
            'state'                       => 'SP',
            'valetInfo'                   => 'Valet no local.',
            'confirmationText'            => 'Por gentileza, confirme sua presença com a nossa equipe.',
            'whatsappMessage'             => 'Meu nome é [INFORME SEU NOME] Gostaria de confirmar minha presença no Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto, no dia 20/8, às 19:00 horas.',
            'shareMessage'                => 'Olá! Tenho o prazer de convidar você para o Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto.\n\nUma nova estação está prestes a florescer.\n\nConfira todos os detalhes do evento e confirme sua presença:\n\n[LINK DO CONVITE]',
            'guestName'                   => '',
            'backgroundImage'             => 'assets/images/chouette_bg.jpg',
            'logoUrl'                     => '',
            'invitationUrl'               => '',
            'whatsappConfirmationNumber'  => '5517981430356',            'adminPassword'               => 'chouette2026',
            'primaryColor'                => '#fdfcf9',
            'secondaryColor'              => '#4A5D4E',
            'accentColor'                 => '#C5B358',
        ];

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
