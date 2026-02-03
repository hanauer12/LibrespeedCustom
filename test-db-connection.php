<?php
// Script de teste de conexão com MySQL
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TESTE DE CONEXÃO MySQL ===\n\n";

// Configurações
$hostname = 'mysql';
$port = '3306';
$database = 'speedtest';
$username = 'speedtest';
$password = 'speedtest123';

echo "Host: $hostname\n";
echo "Port: $port\n";
echo "Database: $database\n";
echo "Username: $username\n\n";

// Teste 1: Verificar extensão PDO MySQL
echo "1. Verificando extensão PDO MySQL... ";
if (extension_loaded('pdo_mysql')) {
    echo "✓ OK\n";
} else {
    echo "✗ ERRO: Extensão pdo_mysql não está carregada!\n";
    exit(1);
}

// Teste 2: Tentar conectar
echo "2. Testando conexão... ";
try {
    $dsn = "mysql:host=$hostname;port=$port;dbname=$database";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✓ Conectado!\n";
} catch (PDOException $e) {
    echo "✗ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

// Teste 3: Verificar tabela
echo "3. Verificando tabela speedtest_users... ";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'speedtest_users'");
    if ($stmt->rowCount() > 0) {
        echo "✓ Tabela existe\n";
    } else {
        echo "✗ ERRO: Tabela não existe!\n";
        exit(1);
    }
} catch (PDOException $e) {
    echo "✗ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

// Teste 4: Inserir dado de teste
echo "4. Inserindo registro de teste... ";
try {
    $stmt = $pdo->prepare("
        INSERT INTO speedtest_users
        (ip, ispinfo, extra, ua, lang, dl, ul, ping, jitter, log)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([
        '127.0.0.1',
        'Test ISP',
        '{"source":"test script"}',
        'Mozilla/5.0 Test',
        'pt-BR',
        '100.5',
        '50.2',
        '20',
        '2',
        'test log'
    ]);

    if ($result) {
        $lastId = $pdo->lastInsertId();
        echo "✓ Registro inserido com ID: $lastId\n";
    } else {
        echo "✗ ERRO ao inserir\n";
    }
} catch (PDOException $e) {
    echo "✗ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

// Teste 5: Ler registros
echo "5. Lendo registros... ";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM speedtest_users");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Total de registros: " . $row['total'] . "\n";
} catch (PDOException $e) {
    echo "✗ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n=== TODOS OS TESTES PASSARAM! ===\n";
?>
