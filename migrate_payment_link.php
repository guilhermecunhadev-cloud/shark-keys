<?php
/**
 * Script de migração para adicionar o campo payment_link na tabela products
 * Execute este arquivo uma vez para garantir que o campo existe no banco de dados
 */

require_once __DIR__ . '/config/db.php';

try {
    $db = db();
    
    // Verificar se a coluna já existe
    $stmt = $db->query("SHOW COLUMNS FROM products LIKE 'payment_link'");
    $exists = $stmt->rowCount() > 0;
    
    if ($exists) {
        echo "✅ O campo 'payment_link' já existe na tabela products.\n";
    } else {
        // Adicionar a coluna
        $db->exec("ALTER TABLE products ADD COLUMN payment_link VARCHAR(500) NULL");
        echo "✅ Campo 'payment_link' adicionado com sucesso na tabela products!\n";
    }
    
    echo "\n✅ Migração concluída!\n";
    echo "Agora você pode usar o campo 'payment_link' no painel admin.\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    exit(1);
}
?>

