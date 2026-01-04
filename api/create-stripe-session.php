<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    if (!current_user()) {
        throw new Exception('Usuário não autenticado');
    }

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido');
    }

    $productId = (int)($input['product_id'] ?? 0);
    $customerEmail = trim($input['customer_email'] ?? '');
    if (!$productId || !$customerEmail) {
        throw new Exception('Dados obrigatórios não fornecidos');
    }

    $db = db();
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) {
        throw new Exception('Produto não encontrado');
    }

    $finalPrice = (float)$product['price'];
    if ((int)$product['promo_percent'] > 0) {
        $finalPrice = (float)$product['price'] * (1 - ((int)$product['promo_percent'] / 100));
    }
    if ($finalPrice <= 0) {
        throw new Exception('Preço inválido');
    }

    $cfg = load_config();
    $baseUrl = rtrim($cfg['app']['base_url'] ?? '', '/');

    // Obter credenciais do Stripe de config ou env
    // Suporta chaves nomeadas como 'secret_key' OU 'stripe.secret_key'
    $stripeSecret = $cfg['stripe']['secret_key']
        ?? $cfg['stripe']['stripe.secret_key']
        ?? getenv('STRIPE_SECRET_KEY');
    $stripePublic = $cfg['stripe']['public_key']
        ?? $cfg['stripe']['stripe.public_key']
        ?? getenv('STRIPE_PUBLIC_KEY');
    if (!$stripeSecret || !$stripePublic) {
        throw new Exception('Stripe não configurado (secret/public key ausente)');
    }

    // Não criar pedido ainda - será criado apenas quando o pagamento for confirmado via webhook
    // Gerar um ID temporário para referência na sessão
    $tempOrderId = 'temp_' . time() . '_' . current_user()['id'];

    // Stripe requer valores em centavos (inteiros)
    $amountInCents = (int)round($finalPrice * 100);

    $successUrl = $cfg['stripe']['success_url']
        ?? $cfg['stripe']['stripe.success_url']
        ?? ($baseUrl . '/pages/success.php?temp_order=' . $tempOrderId);
    $cancelUrl  = $cfg['stripe']['cancel_url']
        ?? $cfg['stripe']['failure_url']
        ?? $cfg['stripe']['stripe.failure_url']
        ?? ($baseUrl . '/pages/failure.php?temp_order=' . $tempOrderId);

    // Criar Checkout Session via HTTP (sem dependências)
    $postFields = http_build_query([
        'mode' => 'payment',
        'payment_method_types[]' => 'card',
        'line_items[0][price_data][currency]' => 'brl',
        'line_items[0][price_data][product_data][name]' => $product['title'],
        'line_items[0][price_data][unit_amount]' => $amountInCents,
        'line_items[0][quantity]' => 1,
        'customer_email' => $customerEmail,
        'success_url' => $successUrl,
        'cancel_url' => $cancelUrl,
        'metadata[temp_order_id]' => (string)$tempOrderId,
        'metadata[product_id]' => (string)$productId,
        'metadata[user_id]' => (string)current_user()['id'],
        'metadata[customer_name]' => current_user()['name'],
        'metadata[customer_email]' => $customerEmail,
    ]);

    $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $stripeSecret,
        'Content-Type: application/x-www-form-urlencoded',
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) {
        throw new Exception('Erro ao conectar ao Stripe: ' . curl_error($ch));
    }
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $session = json_decode($resp, true);
    if ($statusCode >= 400 || !isset($session['url'])) {
        $msg = $session['error']['message'] ?? 'Erro ao criar sessão do Stripe';
        throw new Exception($msg);
    }

    echo json_encode(['success' => true, 'checkout_url' => $session['url'], 'temp_order_id' => $tempOrderId, 'public_key' => $stripePublic]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>


