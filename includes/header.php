<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/session.php';

// Forçar HTTPS - Remove aviso "Not secure"
// Verificar se está em produção e se HTTPS está disponível
if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on") {
    // HTTPS já está ativo, continuar
} elseif (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && $_SERVER["HTTP_X_FORWARDED_PROTO"] === "https") {
    // HTTPS via proxy (comum em alguns hosts)
} elseif (!empty($_SERVER["SERVER_NAME"]) && strpos($_SERVER["SERVER_NAME"], "localhost") === false) {
    // Tentar redirecionar apenas se não for localhost
    $redirectURL = "https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
    header("Location: " . $redirectURL, true, 301);
    exit();
}

$user = current_user();

// Headers para evitar cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!doctype html>
<html lang="pt-br" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title><?= htmlspecialchars(app_name()) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>?v=<?= time() ?>&r=<?= rand(1000,9999) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<header class="topbar">
  <div class="container">
    <div class="topbar-content">
      <a class="brand" href="<?= base_url('index.php') ?>">
        <img src="<?= base_url('includes/fotos/4.png') ?>" alt="Sharkeys Logo" class="brand-logo">
        <span class="brand-text">Sharkeys</span>
      </a>
      
      <nav class="nav">
        <a href="https://chat7keys.gamer.gd/" target="_blank" class="nav-link support-link">
          <span class="nav-icon">💬</span>
          <span class="nav-text">Suporte/Receber</span>
        </a>
        <a href="<?= base_url('pages/products.php') ?>" class="nav-link">
          <span class="nav-icon">🛍️</span>
          <span class="nav-text">Produtos</span>
        </a>
        <a href="<?= base_url('pages/about.php') ?>" class="nav-link">
          <span class="nav-icon">🛡️</span>
          <span class="nav-text">Confiabilidade</span>
        </a>
        
        <?php if ($user): ?>
          <a href="<?= base_url('pages/account.php') ?>" class="nav-link">
            <span class="nav-icon">👤</span>
            <span class="nav-text">Minha conta</span>
          </a>
          <?php if (($user['is_admin'] ?? 0) == 1): ?>
            <a href="<?= base_url('admin/') ?>" class="nav-link admin-link">
              <span class="nav-icon">⚙️</span>
              <span class="nav-text">Admin</span>
            </a>
          <?php endif; ?>
          <a class="btn btn-logout" href="<?= base_url('auth/logout.php') ?>">
            <span class="btn-icon">🚪</span>
            <span class="btn-text">Sair</span>
          </a>
        <?php else: ?>
          <a class="btn btn-primary" href="<?= base_url('auth/login.php') ?>">
            <span class="btn-icon">🔑</span>
            <span class="btn-text">Entrar</span>
          </a>
        <?php endif; ?>
        
        <button id="themeToggle" class="theme-toggle" aria-label="Alternar tema" title="Alternar tema">
          <span class="theme-icon">🌙</span>
        </button>
      </nav>
      
      <!-- Menu mobile -->
      <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
    
    <!-- Menu mobile dropdown -->
    <div class="mobile-menu" id="mobileMenu">
      <nav class="mobile-nav">
        <a href="https://chat7keys.gamer.gd/" target="_blank" class="mobile-nav-link support-link">
          <span class="nav-icon">💬</span>
          <span class="nav-text">Suporte/Receber</span>
        </a>
        <a href="<?= base_url('pages/products.php') ?>" class="mobile-nav-link">
          <span class="nav-icon">→</span>
          <span class="nav-text">Produtos</span>
        </a>
        <a href="<?= base_url('pages/about.php') ?>" class="mobile-nav-link">
          <span class="nav-icon">→</span>
          <span class="nav-text">Confiabilidade</span>
        </a>
        
        <?php if ($user): ?>
          <a href="<?= base_url('pages/account.php') ?>" class="mobile-nav-link">
            <span class="nav-icon">→</span>
            <span class="nav-text">Minha conta</span>
          </a>
          <?php if (($user['is_admin'] ?? 0) == 1): ?>
            <a href="<?= base_url('admin/') ?>" class="mobile-nav-link admin-link">
              <span class="nav-icon">→</span>
              <span class="nav-text">Admin</span>
            </a>
          <?php endif; ?>
          <a class="mobile-nav-link logout-link" href="<?= base_url('auth/logout.php') ?>">
            <span class="nav-icon">🚪</span>
            <span class="nav-text">Sair</span>
          </a>
        <?php else: ?>
          <a class="mobile-nav-link login-link" href="<?= base_url('auth/login.php') ?>">
            <span class="nav-icon">🔑</span>
            <span class="nav-text">Entrar</span>
          </a>
        <?php endif; ?>
      </nav>
    </div>
  </div>
</header>
<main class="container page">
