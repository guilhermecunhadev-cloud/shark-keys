<?php
require_once __DIR__ . '/../includes/header.php';
verify_csrf();

$error = '';$ok='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($name===''||$email===''||strlen($pass)<6){
        $error='Preencha corretamente. Senha com 6+ caracteres.';
    } else {
        try{
            $stmt = db()->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
            $ok='Conta criada! Faça login.';
        }catch(Throwable $e){
            $error='Email já cadastrado.';
        }
    }
}
?>

<div class="auth">
  <h2>Criar conta</h2>
  <?php if ($error): ?><p style="color:var(--danger)"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <?php if ($ok): ?><p style="color:var(--success)"><?= htmlspecialchars($ok) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <fieldset>
      <label>Nome</label>
      <input required name="name">
    </fieldset>
    <fieldset>
      <label>Email</label>
      <input required type="email" name="email">
    </fieldset>
    <fieldset>
      <label>Senha</label>
      <input required type="password" name="password">
    </fieldset>
    <button class="btn-primary" type="submit">Criar</button>
    <a class="btn-secondary" href="<?= base_url('auth/login.php') ?>">Já tenho conta</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

