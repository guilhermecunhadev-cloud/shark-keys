<?php
return [
    // Configurações do Kakto
    // O Kakto usa links de pagamento diretos armazenados no campo payment_link da tabela products
    
    // URLs de retorno após pagamento
    'success_url' => 'https://sharkeys.gamer.gd/pages/success.php',
    'failure_url' => 'https://sharkeys.gamer.gd/pages/failure.php',
    'pending_url' => 'https://sharkeys.gamer.gd/pages/pending.php',
    
    // Modo (sandbox para testes, production para produção)
    'mode' => 'production',
];
?>

