<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM products WHERE id=? AND active=1');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); echo '<p>Produto não encontrado.</p>'; require __DIR__.'/../includes/footer.php'; exit; }
$stock = db()->prepare('SELECT COUNT(*) as c FROM product_keys WHERE product_id=? AND allocated=0');
$stock->execute([$id]);
$stock = (int)$stock->fetch()['c'];
$final = (float)$p['price'] * (1 - ((int)$p['promo_percent']/100));
?>

<div class="flex" style="gap:28px;flex-wrap:wrap">
  <div style="flex:1;min-width:260px">
    <div class="card product-thumb"><img src="<?= htmlspecialchars($p['image'] ?: base_url('assets/img/placeholder.jpg')) ?>" alt=""></div>
  </div>
  <div style="flex:2;min-width:280px">
    <h1 style="margin-top:0;"><?= htmlspecialchars($p['title']) ?></h1>
    <p style="color:var(--muted)"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
    <div class="price" style="margin:14px 0 20px">
      <span class="now" style="font-size:26px">R$ <?= number_format($final,2,',','.') ?></span>
      <?php if ((int)$p['promo_percent']>0): ?><span class="old">R$ <?= number_format((float)$p['price'],2,',','.') ?></span><?php endif; ?>
    </div>
    <p>Estoque: <?= $stock ?></p>
    <form action="<?= base_url('checkout.php') ?>" method="post">
      <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <button class="btn-primary" <?= $stock<=0?'disabled':'' ?>>
        <?= $stock<=0 ? 'Sem estoque' : 'Comprar Agora' ?>
      </button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

