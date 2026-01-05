<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Banner topo com margem de 40px -->
<div class="top-banner-wrapper">
  <img src="<?= base_url('assets/img/Banner Shark.png') ?>" alt="Banner Shark" class="top-banner-img">
</div>

    <meta property="og:url" content="https://sharkeys.gamer.gd/" />
    <meta property="og:image" content="https://imgur.com/a/KppZ27f" />
  	<meta property="og:description" content="Loja nova, segura e simples de se comprar." />
  	<meta property="og:title" content="Compre jogos por menos de R$10!" />
<section class="hero">
  <!-- Banner Principal -->
  <div class="main-banner">
    <img src="<?= base_url('includes/fotos/1.png') ?>" alt="Sharkeys Banner" class="banner-image">
  </div>
  
  <div class="banner">
    <div class="promo-banner">
      <div class="promo-content">
        <h2>Maiores Promoções:</h2>
        <div class="promo-grid">
          <?php
          $promos = db()->query('SELECT * FROM products WHERE active=1 AND promo_percent > 0 ORDER BY promo_percent DESC LIMIT 3')->fetchAll();
          foreach ($promos as $promo):
            $final = (float)$promo['price'] * (1 - ((int)$promo['promo_percent']/100));
          ?>
          <div class="promo-item">
            <div class="promo-badge">-<?= (int)$promo['promo_percent'] ?>%</div>
            <h3><?= htmlspecialchars($promo['title']) ?></h3>
            <div class="promo-price">
              <span class="old">R$ <?= number_format((float)$promo['price'],2,',','.') ?></span>
              <span class="new">R$ <?= number_format($final,2,',','.') ?></span>
            </div>
            <a href="<?= base_url('pages/product.php?id=' . $promo['id']) ?>" class="promo-btn">Comprar</a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="cta">
    <div class="cta-logo-container">
      <img src="<?= base_url('includes/fotos/3.png') ?>" alt="Sharkeys Logo" class="cta-logo">
    </div>
    <h1>Keys Steam com preços imperdíveis</h1>
    <p>Entrega automática após a compra. Loja confiável com histórico público.</p>
    <a class="btn-primary" href="<?= base_url('pages/products.php') ?>">Ver catálogo</a>
  </div>
</section>

<div class="grid" style="grid-template-columns:repeat(3,1fr);margin:10px 0 26px">
  <div class="feature">
    <div class="pill">Segurança</div>
    <div>
      <strong>Pagamento simulado e seguro</strong>
      <div style="color:var(--muted)">Fluxo de compra com alocação de chave e histórico.</div>
    </div>
  </div>
  <div class="feature">
    <div class="pill">Instantâneo</div>
    <div>
      <strong>Entrega imediata</strong>
      <div style="color:var(--muted)">Key liberada assim que o pedido é confirmado.</div>
    </div>
  </div>
  <div class="feature">
    <div class="pill">Suporte</div>
    <div>
      <strong>Atendimento ágil</strong>
      <div style="color:var(--muted)">Ajuda para ativação e dúvidas em minutos.</div>
    </div>
  </div>
 </div>

<!-- Banner Secundário -->
<div class="secondary-banner">
  <img src="<?= base_url('includes/fotos/2.png') ?>" alt="Sharkeys Banner" class="banner-image-secondary">
</div>

<div class="section-title"><span class="dot">★</span><h3>Mais Vendidos</h3></div>

<?php
$stmt = db()->query('SELECT p.*, (SELECT COUNT(*) FROM product_keys k WHERE k.product_id=p.id AND k.allocated=0) as stock FROM products p WHERE active=1 ORDER BY RAND() LIMIT 10');
$products = $stmt->fetchAll();
?>

<div class="grid">
<?php foreach ($products as $p): ?>
  <a class="card" href="<?= base_url('pages/product.php?id=' . $p['id']) ?>">
    <div class="product-thumb">
      <?php if ((int)$p['promo_percent']>0): ?><span class="badge">-<?= (int)$p['promo_percent'] ?>%</span><?php endif; ?>
      <img src="<?= htmlspecialchars($p['image'] ?: base_url('assets/img/placeholder.jpg')) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
    </div>
    <div class="product-body">
      <div class="product-title"><?= htmlspecialchars($p['title']) ?></div>
      <div class="price">
        <?php $final = (float)$p['price'] * (1 - ((int)$p['promo_percent']/100)); ?>
        <span class="now">R$ <?= number_format($final,2,',','.') ?></span>
        <?php if ((int)$p['promo_percent']>0): ?>
          <span class="old">R$ <?= number_format((float)$p['price'],2,',','.') ?></span>
        <?php endif; ?>
      </div>
    </div>
  </a>
<?php endforeach; ?>
</div>

<!-- Botão Ver Mais -->
<div class="view-more-section">
  <a href="<?= base_url('pages/products.php') ?>" class="view-more-btn">
    <span class="btn-icon">→</span>
    <span>Ver Mais Jogos</span>
    <span class="btn-arrow">→</span>
  </a>
</div>

<style>
/* Banner topo 40px de margem */
.top-banner-wrapper { margin: 40px; }
.top-banner-img { display:block; width:100%; height:auto; }

/* Logo Banner Animado */
.logo-banner {
  background: linear-gradient(135deg, rgba(106, 171, 194, 0.1), rgba(139, 197, 212, 0.1));
  border: 1px solid rgba(106, 171, 194, 0.2);
  border-radius: 20px;
  padding: 20px;
  margin: 20px 0;
  text-align: center;
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
  aspect-ratio: 4/1;
}

.logo-container {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
}

.animated-logo {
  width: 300px;
  height: 180px;
  border-radius: 15px;
  position: relative;
  z-index: 2;
  filter: drop-shadow(0 10px 30px rgba(106, 171, 194, 0.3));
  object-fit: contain;
}

.logo-glow {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 320px;
  height: 200px;
  background: radial-gradient(ellipse, rgba(106, 171, 194, 0.3) 0%, transparent 70%);
  border-radius: 50%;
  z-index: 1;
}

.logo-reflection {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
  border-radius: 15px;
  animation: logoReflection 3s ease-in-out infinite;
  z-index: 3;
}

/* Animações do Logo */
@keyframes logoFloat {
  0%, 100% { transform: translateY(0px) rotate(0deg); }
  50% { transform: translateY(-10px) rotate(2deg); }
}

@keyframes logoGlow {
  0% { opacity: 0.6; transform: translate(-50%, -50%) scale(1); }
  100% { opacity: 1; transform: translate(-50%, -50%) scale(1.1); }
}

@keyframes logoReflection {
  0% { transform: translateX(-100%); }
  50% { transform: translateX(100%); }
  100% { transform: translateX(100%); }
}

/* Botão Ver Mais */
.view-more-section {
  text-align: center;
  margin: 40px 0;
  padding: 20px;
}

.view-more-btn {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  color: white;
  text-decoration: none;
  padding: 16px 32px;
  border-radius: 16px;
  font-weight: 600;
  font-size: 18px;
  transition: all 0.3s ease;
  box-shadow: 0 8px 25px rgba(106, 171, 194, 0.3);
  position: relative;
  overflow: hidden;
}

.view-more-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  transition: left 0.5s ease;
}

.view-more-btn:hover::before {
  left: 100%;
}

.view-more-btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 35px rgba(106, 171, 194, 0.4);
  color: white;
  text-decoration: none;
}

.btn-icon {
  font-size: 20px;
  animation: iconPulse 2s ease-in-out infinite;
}

.btn-arrow {
  font-size: 16px;
  transition: transform 0.3s ease;
}

.view-more-btn:hover .btn-arrow {
  transform: translateX(4px);
}

@keyframes iconPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

/* Estilos para Banners e Logo */
.main-banner {
  width: 100%;
  margin-bottom: 24px;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: var(--shadow);
  transition: transform 0.3s ease;
  max-height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--card);
}

.main-banner:hover {
  transform: translateY(-4px);
  box-shadow: 0 15px 35px rgba(106,171,194,.2);
}

.banner-image {
  width: 100%;
  max-height: 300px;
  height: auto;
  display: block;
  object-fit: contain;
  object-position: center;
}

.secondary-banner {
  width: 100%;
  margin: 30px 0;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: var(--shadow);
  transition: transform 0.3s ease;
  max-height: 250px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--card);
}

.secondary-banner:hover {
  transform: translateY(-4px);
  box-shadow: 0 15px 35px rgba(106,171,194,.2);
}

.banner-image-secondary {
  width: 100%;
  max-height: 250px;
  height: auto;
  display: block;
  object-fit: contain;
  object-position: center;
}

.cta-logo-container {
  margin-bottom: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 120px;
}

.cta-logo {
  max-width: 180px;
  max-height: 100px;
  width: auto;
  height: auto;
  border: 3px solid var(--accent);
  border-radius: 16px;
  padding: 12px;
  background: rgba(106, 171, 194, 0.1);
  box-shadow: 0 8px 25px rgba(106, 171, 194, 0.3);
  transition: all 0.3s ease;
  object-fit: contain;
}

@media (max-width: 768px) {
  .main-banner {
    max-height: 200px;
    margin: 20px 0;
    border-radius: 12px;
  }
  
  .banner-image {
    max-height: 200px;
  }
  
  .secondary-banner {
    max-height: 180px;
    margin: 20px 0;
    border-radius: 12px;
  }
  
  .banner-image-secondary {
    max-height: 180px;
  }
  
  .cta-logo-container {
    min-height: 100px;
  }
  
  .cta-logo {
    max-width: 140px;
    max-height: 80px;
    padding: 8px;
  }
}

/* Responsivo Mobile */
@media (max-width: 768px) {
  .container {
    padding: 0 16px;
  }
  
  .hero {
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 30px;
    padding: 0;
  }
  
  .banner {
    padding: 20px;
    min-height: auto;
  }
  
  .promo-banner {
    padding: 20px;
  }
  
  .promo-content h2 {
    font-size: 20px;
    margin-bottom: 16px;
  }
  
  .promo-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .promo-item {
    padding: 16px;
    margin-bottom: 8px;
  }
  
  .promo-item h3 {
    font-size: 16px;
    margin: 8px 0;
  }
  
  .promo-price .new {
    font-size: 18px;
  }
  
  .promo-btn {
    padding: 10px 20px;
    font-size: 14px;
    margin-top: 8px;
  }
  
  .cta {
    padding: 20px;
    text-align: center;
  }
  
  .cta h1 {
    font-size: 24px;
    line-height: 1.3;
    margin-bottom: 12px;
  }
  
  .cta p {
    font-size: 16px;
    margin-bottom: 20px;
    line-height: 1.5;
  }
  
  .btn-primary {
    padding: 14px 28px;
    font-size: 16px;
    align-self: center;
    width: 100%;
    max-width: 280px;
  }
  
  .grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin: 20px 0;
  }
  
  .feature {
    padding: 16px;
    flex-direction: column;
    text-align: center;
    gap: 12px;
  }
  
  .feature .pill {
    font-size: 12px;
    padding: 8px 16px;
    align-self: center;
  }
  
  .section-title {
    font-size: 22px;
    margin: 24px 0 16px;
    justify-content: center;
  }
  
  .section-title .dot {
    font-size: 18px;
  }
  
  .card {
    border-radius: 12px;
    transition: all 0.3s ease;
  }
  
  .product-thumb {
    aspect-ratio: 3/4;
  }
  
  .product-body {
    padding: 12px;
  }
  
  .product-title {
    font-size: 14px;
    line-height: 1.3;
  }
  
  .price .now {
    font-size: 15px;
  }
  
  .price .old {
    font-size: 11px;
  }
  
  .badge {
    font-size: 10px;
    padding: 4px 8px;
  }
  
  .view-more-section {
    margin: 30px 0;
    padding: 0;
  }
  
  .view-more-btn {
    font-size: 16px;
    padding: 16px 32px;
    width: 100%;
    max-width: 300px;
  }
}

@media (max-width: 480px) {
  .container {
    padding: 0 12px;
  }
  
  .hero {
    gap: 16px;
    margin-bottom: 24px;
  }
  
  .banner {
    padding: 16px;
  }
  
  .promo-banner {
    padding: 16px;
  }
  
  .promo-content h2 {
    font-size: 18px;
    margin-bottom: 12px;
  }
  
  .promo-item {
    padding: 12px;
  }
  
  .promo-item h3 {
    font-size: 14px;
    margin: 6px 0;
  }
  
  .promo-price .new {
    font-size: 16px;
  }
  
  .promo-btn {
    padding: 8px 16px;
    font-size: 13px;
  }
  
  .cta {
    padding: 16px;
  }
  
  .cta h1 {
    font-size: 20px;
    margin-bottom: 10px;
  }
  
  .cta p {
    font-size: 14px;
    margin-bottom: 16px;
  }
  
  .btn-primary {
    padding: 12px 24px;
    font-size: 15px;
  }
  
  .grid {
    grid-template-columns: 1fr;
    gap: 12px;
    margin: 16px 0;
  }
  
  .feature {
    padding: 12px;
    gap: 10px;
  }
  
  .feature .pill {
    font-size: 11px;
    padding: 6px 12px;
  }
  
  .section-title {
    font-size: 20px;
    margin: 20px 0 12px;
  }
  
  .section-title .dot {
    font-size: 16px;
  }
  
  .product-body {
    padding: 10px;
  }
  
  .product-title {
    font-size: 13px;
  }
  
  .price .now {
    font-size: 14px;
  }
  
  .price .old {
    font-size: 10px;
  }
  
  .badge {
    font-size: 9px;
    padding: 3px 6px;
  }
  
  .view-more-btn {
    font-size: 15px;
    padding: 14px 28px;
  }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

