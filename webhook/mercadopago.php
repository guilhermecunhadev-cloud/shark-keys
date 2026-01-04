<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/Services/MercadoPagoService.php';
require_once __DIR__ . '/../src/Services/EmailService.php';

// Log para debug
error_log("Webhook Mercado Pago recebido: " . json_encode($_POST));

try {
    $mp = new MercadoPagoService();
    $result = $mp->processWebhook($_POST);
    
    if ($result && $result['status'] === 'approved') {
        $tempOrderId = $result['external_reference'];
        $paymentId = $result['payment_id'];
        
        // Extrair dados do pedido temporário
        $tempData = explode('_', $tempOrderId);
        if (count($tempData) >= 3) {
            $userId = $tempData[2];
        } else {
            error_log("ID temporário inválido: " . $tempOrderId);
            $userId = 0; // Fallback
        }
        
        // Buscar dados da preferência para criar o pedido real
        $db = db();
        
        // Criar pedido real apenas agora que o pagamento foi aprovado
        $orderData = $result['order_data'] ?? [];
        $stmt = $db->prepare("
            INSERT INTO orders (user_id, product_id, customer_name, customer_email, customer_phone, price, total, status, payment_id, payment_method) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'paid', ?, 'mercadopago')
        ");
        $stmt->execute([
            $userId,
            $orderData['product_id'] ?? 0,
            $orderData['customer_name'] ?? '',
            $orderData['customer_email'] ?? '',
            $orderData['customer_phone'] ?? '',
            $orderData['price'] ?? 0,
            $orderData['total'] ?? 0,
            $paymentId
        ]);
        $orderId = $db->lastInsertId();
        
        // Processar entrega do produto
        $order = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $order->execute([$orderId]);
        $orderData = $order->fetch();
        
        if ($orderData) {
            // Buscar produto
            $product = $db->prepare("SELECT * FROM products WHERE id = ?");
            $product->execute([$orderData['product_id']]);
            $productData = $product->fetch();
            
            if ($productData) {
                // Enviar produto por email
                $emailService = new EmailService();
                $emailSent = $emailService->sendProductDelivery(
                    $orderData['customer_email'],
                    $orderData['customer_name'],
                    $productData,
                    $orderData
                );
                
                if ($emailSent) {
                    // Marcar como entregue
                    $delivery = $db->prepare("UPDATE orders SET status = 'delivered', delivered_at = NOW() WHERE id = ?");
                    $delivery->execute([$orderId]);
                    
                    error_log("Produto entregue com sucesso para pedido: " . $orderId);
                } else {
                    error_log("Erro ao enviar email para pedido: " . $orderId);
                }
            }
        }
        
        http_response_code(200);
        echo "OK";
    } else {
        http_response_code(400);
        echo "Invalid notification";
    }
    
} catch (Exception $e) {
    error_log("Erro no webhook: " . $e->getMessage());
    http_response_code(500);
    echo "Error";
}
?>
