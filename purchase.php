<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
verify_csrf();
if (!current_user()) { header('Location: '.base_url('auth/login.php')); exit; }

$pid = (int)($_POST['product_id'] ?? 0);
$pdo = db();
$pdo->beginTransaction();
try{
    $p = $pdo->prepare('SELECT * FROM products WHERE id=? AND active=1 FOR UPDATE');
    $p->execute([$pid]);
    $p = $p->fetch();
    if(!$p){ throw new Exception('Produto indisponível'); }
    $key = $pdo->prepare('SELECT * FROM product_keys WHERE product_id=? AND allocated=0 LIMIT 1 FOR UPDATE');
    $key->execute([$pid]);
    $key = $key->fetch();
    if(!$key){ throw new Exception('Sem estoque disponível'); }
    $final = (float)$p['price'] * (1 - ((int)$p['promo_percent']/100));
    $o = $pdo->prepare('INSERT INTO orders (user_id,total) VALUES (?,?)');
    $o->execute([current_user()['id'],$final]);
    $orderId = (int)$pdo->lastInsertId();
    $oi = $pdo->prepare('INSERT INTO order_items (order_id,product_id,price,key_id) VALUES (?,?,?,?)');
    $oi->execute([$orderId,$pid,$final,$key['id']]);
    $upd = $pdo->prepare('UPDATE product_keys SET allocated=1, allocated_at=NOW() WHERE id=?');
    $upd->execute([$key['id']]);
    $pdo->commit();
    echo '<div class="card" style="padding:16px"><h3>Compra concluída!</h3><p>Sua key:</p><p><code>'.htmlspecialchars($key['cd_key']).'</code></p><p>O histórico completo está na sua conta.</p></div>';
}catch(Throwable $e){
    $pdo->rollBack();
    echo '<p style="color:var(--danger)">'.$e->getMessage().'</p>';
}

require_once __DIR__ . '/includes/footer.php';

