<?php
require_once __DIR__ . '/../includes/header.php';
require_admin();
verify_csrf();
$pdo = db();

if (($_POST['action'] ?? '') === 'add') {
    $product = (int)($_POST['product_id'] ?? 0);
    $bulk = trim($_POST['bulk'] ?? '');
    if ($product>0 && $bulk!==''){
        $lines = preg_split('/\r?\n/', $bulk);
        $stmt = $pdo->prepare('INSERT INTO product_keys (product_id,cd_key) VALUES (?,?)');
        foreach ($lines as $line){ $key = trim($line); if($key!==''){ $stmt->execute([$product,$key]); } }
    }
    header('Location: '.base_url('admin/keys.php'));
    exit;
}

if (($_POST['action'] ?? '') === 'delete') {
    $pdo->prepare('DELETE FROM product_keys WHERE id=?')->execute([(int)$_POST['id']]);
    header('Location: '.base_url('admin/keys.php'));
    exit;
}

$products = $pdo->query('SELECT id,title FROM products ORDER BY title')->fetchAll();
$keys = $pdo->query('SELECT k.*, p.title FROM product_keys k JOIN products p ON p.id=k.product_id ORDER BY k.id DESC LIMIT 200')->fetchAll();
?>

<div class="admin-grid">
  <aside class="sidebar">
    <a href="<?= base_url('admin/') ?>">Dashboard</a>
    <a href="<?= base_url('admin/products.php') ?>">Produtos</a>
    <a class="active" href="#">Chaves</a>
    <a href="<?= base_url('admin/orders.php') ?>">Pedidos</a>
  </aside>
  <section>
    <h2>Adicionar chaves (uma por linha)</h2>
    <form method="post" class="form card" style="padding:16px">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <div class="form row">
        <fieldset>
          <label>Produto</label>
          <select name="product_id" required>
            <?php foreach($products as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option><?php endforeach; ?>
          </select>
        </fieldset>
        <fieldset>
          <label>Chaves</label>
          <textarea name="bulk" rows="6" placeholder="AAAAA-BBBBB-CCCCC"></textarea>
        </fieldset>
      </div>
      <button class="btn-primary" type="submit">Adicionar</button>
    </form>

    <h2 style="margin-top:24px">Últimas chaves</h2>
    <div class="card" style="padding:0;overflow:auto">
      <table class="table">
        <thead><tr><th>ID</th><th>Produto</th><th>Key</th><th>Alocada</th><th></th></tr></thead>
        <tbody>
          <?php foreach($keys as $k): ?>
          <tr>
            <td><?= $k['id'] ?></td>
            <td><?= htmlspecialchars($k['title']) ?></td>
            <td><code><?= htmlspecialchars($k['cd_key']) ?></code></td>
            <td><?= $k['allocated']? 'Sim':'Não' ?></td>
            <td>
              <?php if(!$k['allocated']): ?>
              <form method="post" onsubmit="return confirm('Excluir chave?')">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $k['id'] ?>">
                <button class="btn-secondary">Excluir</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

