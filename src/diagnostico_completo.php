<?php
/**
 * Diagnóstico completo que funciona mesmo sem os includes
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Diagnóstico Completo</title>
    <style>
        body { font-family: monospace; background: #1a1a1a; color: #0f0; padding: 20px; }
        .ok { color: #0f0; }
        .erro { color: #f00; }
        .info { color: #ff0; }
        pre { background: #000; padding: 15px; border-radius: 8px; overflow-x: auto; }
        h1 { color: #6aabc2; }
        h2 { color: #8bc5d4; margin-top: 30px; }
    </style>
</head>
<body>
    <h1>🔍 Diagnóstico Completo do Sistema</h1>
    
    <h2>1. Informações do Servidor</h2>
    <pre>
Document Root: <?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') ?>

Script Filename: <?= htmlspecialchars($_SERVER['SCRIPT_FILENAME'] ?? 'N/A') ?>

Current Directory: <?= htmlspecialchars(__DIR__) ?>

Current File: <?= htmlspecialchars(__FILE__) ?>

PHP Version: <?= PHP_VERSION ?>
    </pre>

    <h2>2. Verificação de Estrutura de Diretórios</h2>
    <pre>
<?php
$dirs = ['includes', 'config', 'pages', 'assets', 'assets/css', 'auth', 'admin'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    $exists = is_dir($path);
    $icon = $exists ? '✅' : '❌';
    echo "$icon $dir: " . ($exists ? "EXISTE" : "NÃO EXISTE") . "\n";
}
?>
    </pre>

    <h2>3. Verificação de Arquivos Críticos</h2>
    <pre>
<?php
$files = [
    'config/app.php',
    'config/db.php',
    'includes/header.php',
    'includes/session.php',
    'includes/footer.php',
    'index.php',
    '.htaccess'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    $exists = file_exists($path);
    $icon = $exists ? '✅' : '❌';
    if ($exists) {
        $size = filesize($path);
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "$icon $file (tamanho: $size bytes, permissões: $perms)\n";
    } else {
        echo "$icon $file NÃO EXISTE\n";
    }
}
?>
    </pre>

    <h2>4. Tentando Carregar Configuração</h2>
    <pre>
<?php
$config_path = __DIR__ . '/config/db.php';
if (file_exists($config_path)) {
    echo "✅ Arquivo config/db.php encontrado\n";
    try {
        require_once $config_path;
        echo "✅ Arquivo carregado com sucesso\n";
        
        if (function_exists('load_config')) {
            echo "✅ Função load_config() disponível\n";
            try {
                $config = load_config();
                echo "✅ Configuração carregada\n";
                echo "   - Base URL: " . ($config['app']['base_url'] ?? 'NÃO DEFINIDO') . "\n";
                echo "   - Debug: " . ($config['app']['debug'] ? 'ATIVO' : 'DESATIVO') . "\n";
            } catch (Throwable $e) {
                echo "❌ Erro ao carregar config: " . $e->getMessage() . "\n";
            }
        } else {
            echo "❌ Função load_config() não encontrada\n";
        }
    } catch (Throwable $e) {
        echo "❌ Erro ao incluir config/db.php: " . $e->getMessage() . "\n";
        echo "   Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
} else {
    echo "❌ Arquivo config/db.php NÃO encontrado\n";
    echo "   Procurando em: $config_path\n";
}
?>
    </pre>

    <h2>5. Teste de Conexão com Banco de Dados</h2>
    <pre>
<?php
if (function_exists('db')) {
    try {
        $db = db();
        echo "✅ Conexão com banco estabelecida\n";
        
        // Testar query
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();
        echo "✅ Query de teste executada\n";
        
        // Verificar tabelas
        $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "✅ Tabelas encontradas: " . count($tables) . "\n";
        foreach ($tables as $table) {
            echo "   - $table\n";
        }
    } catch (PDOException $e) {
        echo "❌ Erro PDO: " . $e->getMessage() . "\n";
        echo "   Código: " . $e->getCode() . "\n";
    } catch (Throwable $e) {
        echo "❌ Erro: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠️ Função db() não disponível (config não carregado)\n";
}
?>
    </pre>

    <h2>6. Extensões PHP</h2>
    <pre>
<?php
$extensions = ['pdo', 'pdo_mysql', 'mbstring', 'session', 'json', 'curl'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    $icon = $loaded ? '✅' : '❌';
    echo "$icon $ext: " . ($loaded ? "CARREGADA" : "NÃO CARREGADA") . "\n";
}
?>
    </pre>

    <h2>7. Conteúdo do Diretório Atual</h2>
    <pre>
<?php
$items = scandir(__DIR__);
$count = 0;
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    $path = __DIR__ . '/' . $item;
    $type = is_dir($path) ? '📁' : '📄';
    $size = is_file($path) ? ' (' . filesize($path) . ' bytes)' : '';
    echo "$type $item$size\n";
    $count++;
    if ($count > 50) {
        echo "... (mostrando apenas os primeiros 50 itens)\n";
        break;
    }
}
?>
    </pre>

    <h2>8. Próximos Passos</h2>
    <div style="background: #000; padding: 15px; border-radius: 8px; margin-top: 20px;">
        <p><strong>Se arquivos estão faltando:</strong></p>
        <ol>
            <li>Faça upload de TODOS os arquivos para o servidor</li>
            <li>Mantenha a estrutura de diretórios (includes/, config/, pages/, etc.)</li>
            <li>Verifique as permissões (644 para arquivos, 755 para diretórios)</li>
            <li>Recarregue esta página após o upload</li>
        </ol>
        
        <p><strong>Se o banco de dados não conecta:</strong></p>
        <ol>
            <li>Verifique as credenciais em config/app.php</li>
            <li>Verifique se o banco existe no painel do InfinityFree</li>
            <li>Execute migrate.php para criar as tabelas</li>
        </ol>
    </div>

    <p style="color: #f00; margin-top: 30px; font-weight: bold;">
        ⚠️ DELETE ESTE ARQUIVO (diagnostico_completo.php) APÓS RESOLVER O PROBLEMA!
    </p>
</body>
</html>

