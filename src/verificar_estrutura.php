<?php
/**
 * Verificador de estrutura de arquivos no servidor
 * Este arquivo mostra onde os arquivos estão e o que está faltando
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Verificação de Estrutura</title>";
echo "<style>body{font-family:monospace;background:#1a1a1a;color:#0f0;padding:20px;}";
echo ".ok{color:#0f0;}.erro{color:#f00;}.info{color:#ff0;}</style></head><body>";
echo "<h1>🔍 Verificação de Estrutura de Arquivos</h1>";
echo "<pre>";

// Informações do servidor
echo "📁 <strong>Informações do Servidor:</strong>\n";
echo "  Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "  Script Filename: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'N/A') . "\n";
echo "  Current Directory: " . __DIR__ . "\n";
echo "  Current File: " . __FILE__ . "\n\n";

// Verificar estrutura de diretórios
echo "📂 <strong>Verificando Diretórios:</strong>\n";
$dirs = [
    'includes',
    'config',
    'pages',
    'assets',
    'assets/css',
    'auth',
    'admin'
];

foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        echo "  ✅ $dir existe\n";
    } else {
        echo "  ❌ $dir NÃO existe\n";
    }
}

echo "\n";

// Verificar arquivos importantes
echo "📄 <strong>Verificando Arquivos Importantes:</strong>\n";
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
    if (file_exists($path)) {
        $size = filesize($path);
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "  ✅ $file existe (tamanho: $size bytes, permissões: $perms)\n";
    } else {
        echo "  ❌ $file NÃO existe\n";
    }
}

echo "\n";

// Listar conteúdo do diretório atual
echo "📋 <strong>Conteúdo do Diretório Atual:</strong>\n";
$items = scandir(__DIR__);
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    $path = __DIR__ . '/' . $item;
    $type = is_dir($path) ? '📁' : '📄';
    echo "  $type $item\n";
}

echo "\n";

// Tentar encontrar includes/header.php em diferentes caminhos
echo "🔍 <strong>Procurando includes/header.php:</strong>\n";
$possible_paths = [
    __DIR__ . '/includes/header.php',
    __DIR__ . '/../includes/header.php',
    dirname(__DIR__) . '/includes/header.php',
    $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php',
    dirname($_SERVER['SCRIPT_FILENAME']) . '/includes/header.php'
];

foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        echo "  ✅ Encontrado em: $path\n";
    } else {
        echo "  ❌ Não encontrado em: $path\n";
    }
}

echo "\n";

// Verificar se podemos incluir o config
echo "⚙️ <strong>Testando Carregamento de Config:</strong>\n";
$config_paths = [
    __DIR__ . '/config/db.php',
    __DIR__ . '/../config/db.php',
];

foreach ($config_paths as $path) {
    if (file_exists($path)) {
        echo "  ✅ Config encontrado em: $path\n";
        try {
            require_once $path;
            echo "  ✅ Config carregado com sucesso!\n";
            if (function_exists('load_config')) {
                echo "  ✅ Função load_config() disponível\n";
            }
        } catch (Throwable $e) {
            echo "  ❌ Erro ao carregar: " . $e->getMessage() . "\n";
        }
        break;
    }
}

echo "\n";

// Instruções
echo "💡 <strong>Próximos Passos:</strong>\n";
echo "  1. Verifique se TODOS os arquivos foram enviados para o servidor\n";
echo "  2. Verifique se a estrutura de diretórios está correta\n";
echo "  3. Se os arquivos não existem, faça upload novamente\n";
echo "  4. Verifique as permissões dos arquivos (devem ser 644 para arquivos, 755 para diretórios)\n";

echo "</pre>";
echo "</body></html>";
?>

