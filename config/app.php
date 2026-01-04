<?php
return [
    'app' => [
        'name' => 'Sharkeys Store',
        'base_url' => 'https://sharkeys.gamer.gd', // Domínio real do InfinityFree
        'debug' => false
    ],
    
    
    'db' => [
        'host' => 'sql308.infinityfree.com',
        'port' => 3306,
        'name' => 'if0_40661399_sharkeys', // Substitua pelo nome do banco
        'user' => 'if0_40661399', // Substitua pelo usuário
        'pass' => 'AfLo1KR3Yd', // Substitua pela senha
        'charset' => 'utf8mb4'
    ],

    'kakto' => [
        'success_url' => 'https://sharkeys.gamer.gd/pages/success.php',
        'failure_url' => 'https://sharkeys.gamer.gd/pages/failure.php',
        'pending_url' => 'https://sharkeys.gamer.gd/pages/pending.php',
        'mode' => 'production'
    ],
    
    'email' => [
        'smtp_host' => 'smtp.infinityfree.com',
        'smtp_port' => 587,
        'smtp_username' => 'noreply@seudominio.infinityfreeapp.com',
        'smtp_password' => 'SUA_SENHA_EMAIL_AQUI',
        'smtp_encryption' => 'tls',
        'from_email' => 'noreply@seudominio.infinityfreeapp.com',
        'from_name' => 'Sharkeys Store',
        'reply_to' => 'suporte@seudominio.infinityfreeapp.com'
    ]
];
?>