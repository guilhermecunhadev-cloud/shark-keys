<?php
require_once __DIR__ . '/../includes/header.php';
require_admin();
verify_csrf();
$pdo = db();

if (($_POST['action'] ?? '') === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'image' => trim($_POST['image'] ?? ''),
        'price' => (float)($_POST['price'] ?? 0),
        'promo_percent' => (int)($_POST['promo_percent'] ?? 0),
        'active' => (int)($_POST['active'] ?? 1),
        'payment_link' => trim($_POST['payment_link'] ?? ''),
    ];
    if ($id>0){
        $stmt = $pdo->prepare('UPDATE products SET title=?,description=?,image=?,price=?,promo_percent=?,active=?,payment_link=? WHERE id=?');
        $stmt->execute([$data['title'],$data['description'],$data['image'],$data['price'],$data['promo_percent'],$data['active'],$data['payment_link'],$id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO products (title,description,image,price,promo_percent,active,payment_link) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$data['title'],$data['description'],$data['image'],$data['price'],$data['promo_percent'],$data['active'],$data['payment_link']]);
    }
    header('Location: '.base_url('admin/products.php'));
    exit;
}

if (($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
    header('Location: '.base_url('admin/products.php'));
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$items = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
?>

<div class="admin-grid">
  <aside class="sidebar">
    <a href="<?= base_url('admin/') ?>">Dashboard</a>
    <a class="active" href="#">Produtos</a>
    <a href="<?= base_url('admin/keys.php') ?>">Chaves</a>
    <a href="<?= base_url('admin/orders.php') ?>">Pedidos</a>
  </aside>
  <section>
    <h2><?= $edit? 'Editar' : 'Novo' ?> produto</h2>
    <form method="post" class="form card" style="padding:16px">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="form row">
        <fieldset>
          <label>Título</label>
          <input name="title" value="<?= htmlspecialchars($edit['title'] ?? '') ?>" required>
        </fieldset>
        <fieldset>
          <label>Imagem (URL)</label>
          <input name="image" value="<?= htmlspecialchars($edit['image'] ?? '') ?>">
        </fieldset>
      </div>
      <fieldset>
        <label>Descrição</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
      </fieldset>
      <div class="form row">
        <fieldset>
          <label>Preço</label>
          <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($edit['price'] ?? '0') ?>">
        </fieldset>
        <fieldset>
          <label>Promo %</label>
          <input type="number" name="promo_percent" value="<?= htmlspecialchars($edit['promo_percent'] ?? '0') ?>" min="0" max="99">
          <small style="color:var(--muted);font-size:12px">Deixe 0 para sem promoção</small>
        </fieldset>
      </div>
      <fieldset>
        <label>Ativo</label>
        <select name="active"><option value="1" <?= (($edit['active'] ?? 1)==1)?'selected':'' ?>>Sim</option><option value="0" <?= (($edit['active'] ?? 1)==0)?'selected':'' ?>>Não</option></select>
      </fieldset>
      <fieldset>
        <label>Link de Pagamento Kakto</label>
        <input type="url" name="payment_link" value="<?= htmlspecialchars($edit['payment_link'] ?? '') ?>" placeholder="https://kakto.com/pagamento/abc123">
        <small style="color:var(--muted);font-size:12px">Cole aqui o link de pagamento do Kakto para este produto</small>
      </fieldset>
      <button class="btn-primary" type="submit">Salvar</button>
    </form>

    <h2 style="margin-top:24px">Produtos</h2>
    <div class="card" style="padding:0">
      <table class="table">
        <thead><tr><th>ID</th><th>Título</th><th>Preço</th><th>Promo</th><th>Ativo</th><th></th></tr></thead>
        <tbody>
          <?php foreach($items as $it): ?>
            <tr>
              <td><?= $it['id'] ?></td>
              <td><?= htmlspecialchars($it['title']) ?></td>
              <td>R$ <?= number_format((float)$it['price'],2,',','.') ?></td>
              <td><?= (int)$it['promo_percent'] ?>%</td>
              <td><?= $it['active']? 'Sim':'Não' ?></td>
              <td class="flex" style="gap:8px">
                <a class="btn-secondary" href="?edit=<?= $it['id'] ?>">Editar</a>
                <form method="post" onsubmit="return confirm('Excluir produto?')">
                  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $it['id'] ?>">
                  <button class="btn-secondary" type="submit">Excluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

