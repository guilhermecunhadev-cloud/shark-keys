<?php
require_once __DIR__ . '/../includes/header.php';
require_admin();
?>

<div class="admin-grid">
  <aside class="sidebar">
    <a class="active" href="<?= base_url('admin/') ?>">Dashboard</a>
    <a href="<?= base_url('admin/products.php') ?>">Produtos</a>
    <a href="<?= base_url('admin/keys.php') ?>">Chaves</a>
    <a href="<?= base_url('admin/orders.php') ?>">Pedidos</a>
  </aside>
  <section>
    <h2>Dashboard</h2>
    <?php
      $stats = [
        'prod' => db()->query('SELECT COUNT(*) c FROM products')->fetch()['c'] ?? 0,
        'keys' => db()->query('SELECT COUNT(*) c FROM product_keys')->fetch()['c'] ?? 0,
        'orders' => db()->query('SELECT COUNT(*) c FROM orders')->fetch()['c'] ?? 0,
        'users' => db()->query('SELECT COUNT(*) c FROM users')->fetch()['c'] ?? 0,
      ];
    ?>
    <div class="grid" style="grid-template-columns:repeat(4,1fr)">
      <div class="card" style="padding:16px">Produtos: <strong><?= $stats['prod'] ?></strong></div>
      <div class="card" style="padding:16px">Chaves: <strong><?= $stats['keys'] ?></strong></div>
      <div class="card" style="padding:16px">Pedidos: <strong><?= $stats['orders'] ?></strong></div>
      <div class="card" style="padding:16px">Usuários: <strong><?= $stats['users'] ?></strong></div>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

