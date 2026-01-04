<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$orderId = isset($_GET['order']) ? (int)$_GET['order'] : null;
$tempOrderId = isset($_GET['temp_order']) ? $_GET['temp_order'] : null;
?>

<div class="success-page">
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1>Pagamento Aprovado!</h1>
        <p>Seu pedido foi confirmado com sucesso.</p>
        <p>Você receberá os produtos por email em alguns minutos.</p>
        <?php if ($orderId): ?>
            <p>Pedido #<?= htmlspecialchars((string)$orderId) ?></p>
        <?php elseif ($tempOrderId): ?>
            <p>Processando pedido...</p>
        <?php endif; ?>

        <div class="success-actions">
            <a href="<?= base_url('pages/account.php') ?>" class="btn-primary">Ver meus pedidos</a>
            <a href="<?= base_url('pages/products.php') ?>" class="btn-secondary">Continuar comprando</a>
        </div>
    </div>
</div>

<style>
.success-page { max-width: 680px; margin: 40px auto; padding: 0 20px; }
.success-container { background: var(--card); border: 1px solid rgba(255,255,255,.06); border-radius: 16px; padding: 32px; text-align: center; }
.success-icon { font-size: 64px; margin-bottom: 12px; }
.success-actions { display: flex; gap: 12px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
.btn-primary, .btn-secondary { padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; }
.btn-primary { background: linear-gradient(135deg, var(--accent), var(--accent-2)); color: #fff; }
.btn-secondary { background: transparent; color: var(--text); border: 1px solid rgba(255,255,255,.2); }
@media (max-width: 768px) { .success-actions { flex-direction: column; } }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


