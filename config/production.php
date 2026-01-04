<?php
// Configurações para produção (Hostinger)
return [
    'database' => [
        'host' => 'localhost', // Hostinger usa localhost
        'dbname' => 'SEU_NOME_DO_BANCO_AQUI', // Substitua pelo nome do banco criado
        'username' => 'SEU_USUARIO_AQUI', // Substitua pelo usuário do banco
        'password' => 'SUA_SENHA_AQUI', // Substitua pela senha do banco
        'charset' => 'utf8mb4'
    ],
    
    'app' => [
        'name' => 'Sharkeys Store',
        'url' => 'https://seudominio.com.br', // Substitua pelo seu domínio
        'debug' => false // Desative em produção
    ],
    
    'mercadopago' => [
        'public_key' => 'APP_USR-7eac5e1c-a81d-46c4-9799-6cc4498b58a4',
        'access_token' => 'APP_USR-1397937574449367-100416-8cc1a25ad98652974edc5000a8c64d25-2903456113',
        'mode' => 'production', // Mude para 'production' quando estiver pronto
        'webhook_url' => 'https://seudominio.com.br/webhook/mercadopago.php',
        'success_url' => 'https://seudominio.com.br/pages/success.php',
        'failure_url' => 'https://seudominio.com.br/pages/failure.php',
        'pending_url' => 'https://seudominio.com.br/pages/pending.php'
    ],
    
    'email' => [
        'smtp_host' => 'smtp.hostinger.com', // SMTP da Hostinger
        'smtp_port' => 587,
        'smtp_username' => 'noreply@seudominio.com.br', // Email da Hostinger
        'smtp_password' => 'SUA_SENHA_EMAIL_AQUI',
        'smtp_encryption' => 'tls',
        'from_email' => 'noreply@seudominio.com.br',
        'from_name' => 'Sharkeys Store',
        'reply_to' => 'suporte@seudominio.com.br'
    ]
];
?>
