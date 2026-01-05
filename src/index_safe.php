<?php
/**
 * Versão segura do index.php com tratamento de erros
 * Use este arquivo temporariamente para diagnosticar problemas
 */

// Ativar exibição de erros temporariamente
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once __DIR__ . '/includes/header.php';
} catch (Throwable $e) {
    die("Erro ao carregar header: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine());
}

?>
    <meta property="og:url" content="https://7keys.ct.ws/" />
    <meta property="og:image" content="https://imgur.com/a/KppZ27f" />
  	<meta property="og:description" content="Loja nova, segura e simples de se comprar." />
  	<meta property="og:title" content="Compre jogos por menos de R$10!" />
<section class="hero">
  <div class="banner">
    <div class="promo-banner">
      <div class="promo-content">
        <h2>Maiores Promoções:</h2>
        <div class="promo-grid">
          <?php
          try {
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
          <?php 
              endforeach;
          } catch (Throwable $e) {
              echo "<p style='color: #f00; padding: 20px;'>Erro ao carregar produtos: " . htmlspecialchars($e->getMessage()) . "</p>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
// Resto do código do index.php...
// Por enquanto, vamos apenas mostrar que o header carregou
echo "<div style='padding: 20px; background: #1a1a1a; color: #0f0; border-radius: 8px; margin: 20px;'>";
echo "<h2>✅ Header carregado com sucesso!</h2>";
echo "<p>Se você está vendo esta mensagem, o problema está nas queries do banco de dados.</p>";
echo "</div>";
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

