<?php
// Configurações para InfinityFree
return [
    'database' => [
        'host' => 'sql110.infinityfree.com', // InfinityFree usa localhost
        'dbname' => 'if0_40092143_sitepro', // Substitua pelo nome do banco criado
        'username' => 'if0_40092143', // Substitua pelo usuário do banco
        'password' => 'Rh98POjgNHKP4', // Substitua pela senha do banco
        'charset' => 'utf8mb4'
    ],
    
    'app' => [
        'name' => 'Sharkeys Store',
        'url' => 'https://seudominio.infinityfreeapp.com', // Substitua pelo seu subdomínio
        'debug' => false // Desative em produção
    ],
    
    'mercadopago' => [
        'public_key' => 'APP_USR-87476883-019a-4118-9f5f-6ca8bf358543',
        'access_token' => 'APP_USR-8764979420979322-100416-df89d1a9ef90dae38631183ea6354794-753937573',
        'mode' => 'production', // Mude para 'production' quando estiver pronto
        'webhook_url' => 'https://seudominio.infinityfreeapp.com/webhook/mercadopago.php',
        'success_url' => 'https://seudominio.infinityfreeapp.com/pages/success.php',
        'failure_url' => 'https://seudominio.infinityfreeapp.com/pages/failure.php',
        'pending_url' => 'https://seudominio.infinityfreeapp.com/pages/pending.php'
    ],
    
    'email' => [
        'smtp_host' => 'smtp.infinityfree.com', // SMTP do InfinityFree
        'smtp_port' => 587,
        'smtp_username' => 'noreply@seudominio.infinityfreeapp.com', // Email do InfinityFree
        'smtp_password' => 'SUA_SENHA_EMAIL_AQUI',
        'smtp_encryption' => 'tls',
        'from_email' => 'noreply@seudominio.infinityfreeapp.com',
        'from_name' => 'Sharkeys Store',
        'reply_to' => 'suporte@seudominio.infinityfreeapp.com'
    ]
];
?>
