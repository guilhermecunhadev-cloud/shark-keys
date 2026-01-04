<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/Services/MercadoPagoService.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    $rawInput = file_get_contents('php://input');
    error_log("Raw input received: " . $rawInput);
    
    $input = json_decode($rawInput, true);
    
    // Verificar se o JSON foi decodificado corretamente
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error: " . json_last_error_msg());
        throw new Exception('Erro ao decodificar JSON: ' . json_last_error_msg());
    }
    
    error_log("Decoded input: " . print_r($input, true));
    
    if (!current_user()) {
        throw new Exception('Usuário não autenticado');
    }
    
    $productId = $input['product_id'] ?? null;
    $customerName = $input['customer_name'] ?? '';
    $customerEmail = $input['customer_email'] ?? '';
    $customerPhone = $input['customer_phone'] ?? '';
    $amount = $input['amount'] ?? 0;
    
    if (!$productId || !$customerName || !$customerEmail || !$amount) {
        throw new Exception('Dados obrigatórios não fornecidos');
    }
    
    // Buscar produto
    $db = db();
    $product = $db->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
    $product->execute([$productId]);
    $product = $product->fetch();
    
    if (!$product) {
        throw new Exception('Produto não encontrado');
    }
    
    // Calcular preço final
    $product['final_price'] = (float) $product['price'];
    if ($product['promo_percent'] > 0) {
        $product['final_price'] = (float) $product['price'] * (1 - (float) $product['promo_percent'] / 100);
    }
    
    // Garantir que o preço seja um número válido
    if (!is_numeric($product['final_price']) || $product['final_price'] <= 0) {
        throw new Exception('Preço inválido: ' . $product['final_price']);
    }
    
    // Não criar pedido ainda - será criado apenas quando o pagamento for confirmado via webhook
    // Gerar um ID temporário para referência na preferência
    $tempOrderId = 'temp_' . time() . '_' . current_user()['id'];
    
    // Criar preferência no Mercado Pago
    $mp = new MercadoPagoService();
    
    $preferenceData = [
        'order_id' => $tempOrderId,
        'product_title' => $product['title'],
        'price' => $product['final_price'],
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'user_id' => current_user()['id'],
        'product_id' => $productId,
        'customer_phone' => $customerPhone
    ];
    
    error_log("API - Dados para MercadoPago: " . json_encode($preferenceData));
    error_log("API - Preço final: " . $product['final_price'] . " (tipo: " . gettype($product['final_price']) . ")");
    
    $preference = $mp->createPreference($preferenceData);
    
    if (!$preference || !isset($preference['init_point'])) {
        throw new Exception('Erro ao criar preferência de pagamento');
    }
    
    echo json_encode([
        'success' => true,
        'payment_url' => $preference['init_point'],
        'temp_order_id' => $tempOrderId
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
