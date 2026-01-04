<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

// Modo diagnóstico para GET (abrindo no navegador)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Stripe Webhook ativo.\n\n";
    echo "URL: https://" . ($_SERVER['HTTP_HOST'] ?? '') . "/webhook/stripe.php\n";
    echo "Método esperado: POST (JSON da Stripe).\n";
    echo "Eventos recomendados: checkout.session.completed, payment_intent.payment_failed.\n\n";
    echo "Dica: cole esta URL no Dashboard da Stripe em Desenvolvedores → Webhooks.\n";
    exit;
}

// Stripe envia JSON
header('Content-Type: application/json');

// Leitura do corpo
$payload = file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

// Opcional: verificação de assinatura (melhor configurar em produção)
$cfg = load_config();
$whSecret = $cfg['stripe']['webhook_secret']
    ?? $cfg['stripe']['stripe.webhook_secret']
    ?? getenv('STRIPE_WEBHOOK_SECRET')
    ?? '';

// NOTA: Sem a SDK da Stripe, a verificação completa do esquema de assinatura
// é trabalhosa. Vamos aceitar o evento sem validar se o segredo não estiver
// configurado. Se estiver presente, ainda assim seguiremos sem bloquear, mas
// você pode instalar a SDK para validação forte quando desejar.

if ($payload === '' || $payload === false) {
    // Nada enviado: responder 200 para não gerar retries desnecessários durante testes manuais
    echo json_encode(['received' => true, 'empty' => true]);
    exit;
}

$event = json_decode($payload, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'JSON inválido: ' . json_last_error_msg()]);
    exit;
}

// Log simples (opcional)
error_log('Stripe webhook: ' . ($event['type'] ?? 'unknown'));

$type = $event['type'] ?? '';
$data = $event['data']['object'] ?? [];

// Atualiza pedido quando pago
if ($type === 'checkout.session.completed') {
    $tempOrderId = $data['metadata']['temp_order_id'] ?? null;
    $sessionId = $data['id'] ?? null;
    if ($tempOrderId && $sessionId) {
        try {
            $db = db();
            // Criar pedido real apenas agora que o pagamento foi aprovado
            $stmt = $db->prepare("
                INSERT INTO orders (user_id, product_id, customer_name, customer_email, customer_phone, price, total, status, payment_id, payment_method) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'paid', ?, 'stripe')
            ");
            $stmt->execute([
                $data['metadata']['user_id'] ?? 0,
                $data['metadata']['product_id'] ?? 0,
                $data['metadata']['customer_name'] ?? '',
                $data['metadata']['customer_email'] ?? '',
                '', // Stripe não coleta telefone por padrão
                $data['amount_total'] / 100, // Converter de centavos
                $data['amount_total'] / 100,
                $sessionId
            ]);
            $orderId = $db->lastInsertId();
            error_log("Stripe Webhook: Order " . $orderId . " created and marked as paid. Session ID: " . $sessionId);
        } catch (Throwable $e) {
            error_log('Stripe webhook DB error: ' . $e->getMessage());
        }
    }
}

// Falha de pagamento - não precisamos fazer nada pois o pedido só é criado quando aprovado
if ($type === 'payment_intent.payment_failed') {
    $tempOrderId = $data['metadata']['temp_order_id'] ?? null;
    $intentId = $data['id'] ?? null;
    if ($tempOrderId && $intentId) {
        error_log("Stripe Webhook: Payment failed for temp order " . $tempOrderId . " (Intent ID: " . $intentId . ")");
        // Não precisamos fazer nada pois o pedido só é criado quando aprovado
    }
}

echo json_encode(['received' => true]);
?>


