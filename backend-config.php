<?php
/*
 * Configuração do LibreSpeed para MySQL
 * Este arquivo configura a conexão com o banco de dados e telemetria
 */

// Configuração do banco de dados
$db_type = 'mysql';
$db_hostname = 'mysql';  // Nome do serviço no docker-compose
$db_name = 'speedtest';
$db_username = 'speedtest';
$db_password = 'speedtest123';
$db_port = '3306';

// Habilitar telemetria (salvar resultados)
$enable_telemetry = true;

// ID do servidor (útil se você tiver múltiplos servidores)
$server_id = 1;

// Configurações de privacidade
$redact_ip_addresses = false;  // Se true, salva IPs de forma ofuscada

// Conexão PDO
try {
    $db = new PDO("$db_type:host=$db_hostname;port=$db_port;dbname=$db_name;charset=utf8mb4",
                  $db_username,
                  $db_password,
                  [
                      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                      PDO::ATTR_EMULATE_PREPARES => false
                  ]);
} catch (PDOException $e) {
    error_log("Erro na conexão com o banco de dados: " . $e->getMessage());
    $db = null;
}
?>
