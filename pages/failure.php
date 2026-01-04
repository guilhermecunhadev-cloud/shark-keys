<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$orderId = isset($_GET['order']) ? (int)$_GET['order'] : null;
$tempOrderId = isset($_GET['temp_order']) ? $_GET['temp_order'] : null;
?>

<div class="failure-page">
    <div class="failure-container">
        <div class="failure-icon">❌</div>
        <h1>Pagamento não aprovado</h1>
        <p>Não conseguimos concluir seu pagamento. Você pode tentar novamente.</p>
        <p>Tente novamente ou entre em contato conosco.</p>
        <?php if ($orderId): ?>
            <p>Pedido #<?= htmlspecialchars((string)$orderId) ?></p>
        <?php elseif ($tempOrderId): ?>
            <p>Processo cancelado</p>
        <?php endif; ?>

        <div class="failure-actions">
            <a href="<?= base_url('pages/products.php') ?>" class="btn-primary">Tentar novamente</a>
            <a href="<?= base_url('pages/account.php') ?>" class="btn-secondary">Ver meus pedidos</a>
        </div>
    </div>
</div>

<style>
.failure-page { max-width: 680px; margin: 40px auto; padding: 0 20px; }
.failure-container { background: var(--card); border: 1px solid rgba(255,255,255,.06); border-radius: 16px; padding: 32px; text-align: center; }
.failure-icon { font-size: 64px; margin-bottom: 12px; }
.failure-actions { display: flex; gap: 12px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
.btn-primary, .btn-secondary { padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; }
.btn-primary { background: linear-gradient(135deg, var(--accent), var(--accent-2)); color: #fff; }
.btn-secondary { background: transparent; color: var(--text); border: 1px solid rgba(255,255,255,.2); }
@media (max-width: 768px) { .failure-actions { flex-direction: column; } }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


