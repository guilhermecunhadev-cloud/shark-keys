<?php
/**
 * Arquivo de diagnóstico para identificar erros HTTP 500
 * Acesse: https://7keys.ct.ws/test.php
 * DELETE ESTE ARQUIVO APÓS RESOLVER O PROBLEMA!
 */

// Ativar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>🔍 Diagnóstico do Sistema</h1>";
echo "<pre style='background: #1a1a1a; color: #0f0; padding: 20px; border-radius: 8px;'>";

// 1. Verificar versão do PHP
echo "✅ PHP Version: " . PHP_VERSION . "\n\n";

// 2. Verificar se os arquivos existem
$files = [
    'config/app.php',
    'config/db.php',
    'includes/header.php',
    'includes/session.php'
];

echo "📁 Verificando arquivos:\n";
foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "  ✅ $file existe\n";
    } else {
        echo "  ❌ $file NÃO existe\n";
    }
}
echo "\n";

// 3. Tentar carregar configuração
echo "⚙️ Testando configuração:\n";
try {
    if (file_exists(__DIR__ . '/config/app.php')) {
        $config = require __DIR__ . '/config/app.php';
        echo "  ✅ Arquivo de configuração carregado\n";
        echo "  - Base URL: " . ($config['app']['base_url'] ?? 'NÃO DEFINIDO') . "\n";
        echo "  - Debug: " . ($config['app']['debug'] ? 'ATIVO' : 'DESATIVO') . "\n";
    } else {
        echo "  ❌ Arquivo config/app.php não encontrado\n";
    }
} catch (Throwable $e) {
    echo "  ❌ ERRO ao carregar config: " . $e->getMessage() . "\n";
    echo "  Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
echo "\n";

// 4. Tentar conectar ao banco de dados
echo "🗄️ Testando conexão com banco de dados:\n";
try {
    if (file_exists(__DIR__ . '/config/db.php')) {
        require_once __DIR__ . '/config/db.php';
        $db = db();
        echo "  ✅ Conexão com banco de dados estabelecida\n";
        
        // Testar query simples
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();
        echo "  ✅ Query de teste executada com sucesso\n";
    } else {
        echo "  ❌ Arquivo config/db.php não encontrado\n";
    }
} catch (PDOException $e) {
    echo "  ❌ ERRO de conexão PDO: " . $e->getMessage() . "\n";
    echo "  Código: " . $e->getCode() . "\n";
} catch (Throwable $e) {
    echo "  ❌ ERRO ao conectar: " . $e->getMessage() . "\n";
    echo "  Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
echo "\n";

// 5. Verificar extensões PHP necessárias
echo "🔌 Extensões PHP:\n";
$extensions = ['pdo', 'pdo_mysql', 'mbstring', 'session', 'json'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "  ✅ $ext está carregada\n";
    } else {
        echo "  ❌ $ext NÃO está carregada\n";
    }
}
echo "\n";

// 6. Verificar permissões
echo "🔐 Permissões de diretórios:\n";
$dirs = ['config', 'includes', 'pages'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "  📁 $dir: $perms " . (is_readable($path) ? '✅ legível' : '❌ não legível') . "\n";
    }
}
echo "\n";

// 7. Testar includes
echo "📦 Testando includes:\n";
try {
    if (file_exists(__DIR__ . '/includes/session.php')) {
        require_once __DIR__ . '/includes/session.php';
        echo "  ✅ includes/session.php carregado\n";
    }
    
    if (file_exists(__DIR__ . '/includes/header.php')) {
        // Não vamos incluir o header completo para não quebrar o teste
        echo "  ✅ includes/header.php existe\n";
    }
} catch (Throwable $e) {
    echo "  ❌ ERRO ao carregar includes: " . $e->getMessage() . "\n";
    echo "  Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
echo "\n";

// 8. Informações do servidor
echo "🖥️ Informações do servidor:\n";
echo "  - Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "\n";
echo "  - Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "  - Script Path: " . __DIR__ . "\n";
echo "  - HTTP Host: " . ($_SERVER['HTTP_HOST'] ?? 'N/A') . "\n";
echo "\n";

echo "</pre>";
echo "<p style='color: #f00; font-weight: bold;'>⚠️ DELETE ESTE ARQUIVO (test.php) APÓS RESOLVER O PROBLEMA!</p>";
?>

