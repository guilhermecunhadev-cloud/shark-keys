<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/Services/EmailService.php';

// Este arquivo processa pagamentos confirmados manualmente
// Como você não tem webhook automático, você pode:
// 1. Acessar este arquivo manualmente após cada venda
// 2. Ou criar um cron job que roda a cada 5 minutos

function processConfirmedPayments() {
    $pdo = db();
    
    // Buscar pagamentos confirmados que ainda não foram processados
    $stmt = $pdo->prepare("
        SELECT o.*, u.email, u.name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.status = 'paid' AND o.delivered = 0
    ");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $emailService = new EmailService();
    $processed = 0;
    
    foreach ($orders as $order) {
        // Buscar itens da ordem
        $stmt = $pdo->prepare("
            SELECT oi.*, p.name as product_name, p.category 
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order['id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $delivered = true;
        
        foreach ($items as $item) {
            if ($item['category'] === 'CONTA') {
                // Entregar conta
                $account = deliverAccount($pdo, $item);
                if ($account) {
                    $emailService->sendAccountEmail(
                        $order['email'],
                        $order['name'],
                        $item['product_name'],
                        $account,
                        $order['id']
                    );
                } else {
                    $delivered = false;
                }
            } else {
                // Entregar key
                $key = deliverKey($pdo, $item);
                if ($key) {
                    $emailService->sendKeyEmail(
                        $order['email'],
                        $order['name'],
                        $item['product_name'],
                        $key,
                        $order['id']
                    );
                } else {
                    $delivered = false;
                }
            }
        }
        
        if ($delivered) {
            // Marcar como entregue
            $stmt = $pdo->prepare("UPDATE orders SET delivered = 1, delivered_at = NOW() WHERE id = ?");
            $stmt->execute([$order['id']]);
            $processed++;
        }
    }
    
    return $processed;
}

function deliverAccount($pdo, $item) {
    // Buscar conta disponível
    $stmt = $pdo->prepare("
        SELECT * FROM accounts 
        WHERE product_id = ? AND allocated = 0 
        LIMIT 1
    ");
    $stmt->execute([$item['product_id']]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($account) {
        // Marcar como alocada
        $stmt = $pdo->prepare("
            UPDATE accounts 
            SET allocated = 1, order_id = ?, allocated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$item['order_id'], $account['id']]);
        
        return [
            'email' => $account['email'],
            'password' => $account['password'],
            'steam_guard' => $account['steam_guard']
        ];
    }
    
    return null;
}

function deliverKey($pdo, $item) {
    // Buscar key disponível
    $stmt = $pdo->prepare("
        SELECT * FROM product_keys 
        WHERE product_id = ? AND allocated = 0 
        LIMIT 1
    ");
    $stmt->execute([$item['product_id']]);
    $key = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($key) {
        // Marcar como alocada
        $stmt = $pdo->prepare("
            UPDATE product_keys 
            SET allocated = 1, order_id = ?, allocated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$item['order_id'], $key['id']]);
        
        return $key['key_code'];
    }
    
    return null;
}

// Executar processamento
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    $processed = processConfirmedPayments();
    echo "Processados: $processed pedidos";
} else {
    echo "Acesse via POST ou ?auto=1 para processar pagamentos";
}
?>
