<?php
require_once __DIR__ . '/../includes/header.php';
verify_csrf();

$error = '';
// Garantir admin seed caso DB esteja vazio
try{
  $hasUser = db()->query('SELECT id FROM users LIMIT 1')->fetch();
  if(!$hasUser){
    $cfg = load_config()['app'];
    $stmt = db()->prepare('INSERT INTO users (name,email,password,is_admin) VALUES (?,?,?,1)');
    $stmt->execute(['Administrador',$cfg['admin_default_email'],password_hash($cfg['admin_default_password'],PASSWORD_DEFAULT)]);
  }
}catch(Throwable $e){}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user;
        header('Location: ' . base_url('index.php'));
        exit;
    } else {
        $error = 'Credenciais inválidas';
    }
}
?>

<div class="auth">
  <h2>Entrar</h2>
  <?php if ($error): ?><p style="color:var(--danger)"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <fieldset>
      <label>Email</label>
      <input required type="email" name="email">
    </fieldset>
    <fieldset>
      <label>Senha</label>
      <input required type="password" name="password">
    </fieldset>
    <button class="btn-primary" type="submit">Entrar</button>
    <a class="btn-secondary" href="<?= base_url('auth/register.php') ?>">Criar conta</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

