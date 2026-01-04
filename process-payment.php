<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
verify_csrf();

if (!current_user()) { 
    header('Location: ' . base_url('auth/login.php')); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['payment_confirmed'])) {
    header('Location: ' . base_url('pages/products.php'));
    exit;
}

$pid = (int)($_POST['product_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$pdo = db();

$pdo->beginTransaction();
try {
    // Verificar produto e estoque
    $product = $pdo->prepare('SELECT * FROM products WHERE id=? AND active=1 FOR UPDATE');
    $product->execute([$pid]);
    $product = $product->fetch();
    
    if (!$product) {
        throw new Exception('Produto indisponível');
    }
    
    $key = $pdo->prepare('SELECT * FROM product_keys WHERE product_id=? AND allocated=0 LIMIT 1 FOR UPDATE');
    $key->execute([$pid]);
    $key = $key->fetch();
    
    if (!$key) {
        throw new Exception('Sem estoque disponível');
    }
    
    // Criar pedido
    $order = $pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)');
    $order->execute([current_user()['id'], $amount]);
    $orderId = (int)$pdo->lastInsertId();
    
    // Criar item do pedido
    $item = $pdo->prepare('INSERT INTO order_items (order_id, product_id, price, key_id) VALUES (?, ?, ?, ?)');
    $item->execute([$orderId, $pid, $amount, $key['id']]);
    
    // Marcar chave como alocada
    $update = $pdo->prepare('UPDATE product_keys SET allocated=1, allocated_at=NOW() WHERE id=?');
    $update->execute([$key['id']]);
    
    $pdo->commit();
    
    // Redirecionar para página de sucesso
    header('Location: ' . base_url('payment-success.php?order=' . $orderId . '&key=' . urlencode($key['cd_key'])));
    exit;
    
} catch (Throwable $e) {
    $pdo->rollBack();
    echo '<div class="card" style="padding:20px;text-align:center">
            <h3 style="color:var(--danger)">Erro no pagamento</h3>
            <p>' . htmlspecialchars($e->getMessage()) . '</p>
            <a href="' . base_url('pages/products.php') . '" class="btn-primary">Voltar</a>
          </div>';
}

require_once __DIR__ . '/includes/footer.php';
?>