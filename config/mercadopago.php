<?php
return [
    // Credenciais do Mercado Pago
    'public_key' => 'APP_USR-87476883-019a-4118-9f5f-6ca8bf358543', // Cole aqui a Public Key que começa com TEST-
    'access_token' => 'APP_USR-8764979420979322-100416-df89d1a9ef90dae38631183ea6354794-753937573', // Cole aqui o Access Token que começa com TEST-
    
    // Configurações do Webhook
    'webhook_url' => 'http://localhost/sitepro/webhook/mercadopago.php',
    
    // Configurações de pagamento
    'currency' => 'BRL',
    'country' => 'BR',
    
    // Configurações de notificação
    'notification_url' => 'http://localhost/sitepro/webhook/mercadopago.php',
    'success_url' => 'http://localhost/sitepro/pages/success.php',
    'failure_url' => 'http://localhost/sitepro/pages/failure.php',
    'pending_url' => 'http://localhost/sitepro/pages/pending.php',
    
    // Modo (sandbox para testes, production para produção)
    'mode' => 'production', // Mude para 'production' quando estiver pronto
];
?>
