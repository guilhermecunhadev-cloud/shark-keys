<?php
require_once __DIR__ . '/../includes/header.php';
require_admin();
$orders = db()->query("SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.status IN ('paid', 'delivered') ORDER BY o.id DESC LIMIT 200")->fetchAll();
?>

<div class="admin-grid">
  <aside class="sidebar">
    <a href="<?= base_url('admin/') ?>">Dashboard</a>
    <a href="<?= base_url('admin/products.php') ?>">Produtos</a>
    <a href="<?= base_url('admin/keys.php') ?>">Chaves</a>
    <a class="active" href="#">Pedidos</a>
  </aside>
  <section>
    <h2>Pedidos</h2>
    <div class="card" style="padding:0;overflow:auto">
      <table class="table">
        <thead><tr><th>ID</th><th>Usuário</th><th>Cliente</th><th>Total</th><th>Status</th><th>Método</th><th>Data</th></tr></thead>
        <tbody>
        <?php foreach($orders as $o): ?>
          <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['email']) ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td>R$ <?= number_format((float)$o['total'],2,',','.') ?></td>
            <td><span class="status status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
            <td><?= ucfirst($o['payment_method'] ?? 'N/A') ?></td>
            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
.status {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}
.status-paid { background: #d4edda; color: #155724; }
.status-delivered { background: #cce5ff; color: #004085; }
.status-pending { background: #fff3cd; color: #856404; }
.status-cancelled { background: #f8d7da; color: #721c24; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

