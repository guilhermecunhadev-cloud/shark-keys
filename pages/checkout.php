<?php require_once __DIR__ . '/../includes/header.php'; ?>

<?php
if (!current_user()) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

$productId = $_GET['id'] ?? null;
if (!$productId) {
    header('Location: ' . base_url('pages/products.php'));
    exit;
}

$db = db();
$product = $db->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
$product->execute([$productId]);
$product = $product->fetch();

if (!$product) {
    header('Location: ' . base_url('pages/products.php'));
    exit;
}

// Calcular preço final
$product['final_price'] = $product['price'];
if ($product['promo_percent'] > 0) {
    $product['final_price'] = $product['price'] * (1 - $product['promo_percent'] / 100);
}

$user = current_user();
?>

<div class="checkout-page">
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Finalizar Compra</h1>
            <p>Complete seu pedido de forma segura</p>
        </div>

        <div class="checkout-content">
            <!-- Resumo do Produto -->
            <div class="product-summary">
                <div class="product-image">
                    <img src="<?= htmlspecialchars((strpos((string)$product['image'], 'http')===0) ? $product['image'] : base_url($product['image'])) ?>" alt="<?= htmlspecialchars($product['title']) ?>">
                </div>
                <div class="product-details">
                    <h3><?= htmlspecialchars($product['title']) ?></h3>
                    <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>
                    <div class="price-info">
                        <?php if ($product['promo_percent'] > 0): ?>
                            <span class="old-price">R$ <?= number_format($product['price'], 2, ',', '.') ?></span>
                            <span class="new-price">R$ <?= number_format($product['final_price'], 2, ',', '.') ?></span>
                            <span class="discount">-<?= $product['promo_percent'] ?>%</span>
                        <?php else: ?>
                            <span class="price">R$ <?= number_format($product['final_price'], 2, ',', '.') ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Área de Pagamento -->
            <div class="checkout-form">
                <h3>Finalizar Pagamento</h3>
                
                <!-- Informações de Pagamento -->
                <div class="payment-methods">
                    <div class="payment-info-box">
                        <div class="payment-info">
                            <h4>💳 Kakto</h4>
                            <p>Pagamento seguro via Kakto</p>
                        </div>
                    </div>
                </div>

                <div class="checkout-actions">
                    <button type="button" class="btn-secondary" onclick="history.back()">Voltar</button>
                    <?php if (!empty($product['payment_link'])): ?>
                        <a href="<?= htmlspecialchars($product['payment_link']) ?>" target="_blank" class="btn-primary" id="payButton">
                            <span class="btn-icon">💳</span>
                            <span>Pagar com Kakto R$ <?= number_format($product['final_price'], 2, ',', '.') ?></span>
                        </a>
                    <?php else: ?>
                        <button type="button" class="btn-primary" disabled>
                            <span class="btn-icon">⚠️</span>
                            <span>Link de pagamento não configurado</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page {
    min-height: 100vh;
    background: var(--bg);
    padding: 20px 0;
}

.checkout-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.checkout-header {
    text-align: center;
    margin-bottom: 40px;
}

.checkout-header h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.checkout-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: start;
}

.product-summary {
    background: var(--card);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px;
    padding: 24px;
    position: sticky;
    top: 100px;
}

.product-image {
    width: 100%;
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-details h3 {
    font-size: 1.5rem;
    margin-bottom: 12px;
    color: var(--text);
}

.product-description {
    color: var(--muted);
    margin-bottom: 20px;
    line-height: 1.6;
}

.price-info {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.old-price {
    color: var(--muted);
    text-decoration: line-through;
    font-size: 1rem;
}

.new-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--success);
}

.discount {
    background: var(--danger);
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
}

.price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--success);
}

.checkout-form {
    background: var(--card);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px;
    padding: 24px;
}

.checkout-form h3 {
    margin-bottom: 20px;
    color: var(--text);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--text);
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 8px;
    background: var(--bg);
    color: var(--text);
    font-size: 16px;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(106, 171, 194, 0.1);
}

.payment-methods {
    margin: 30px 0;
}

.payment-methods h3 {
    margin-bottom: 16px;
}

.payment-options {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.payment-info-box {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    border: 2px solid var(--accent);
    border-radius: 12px;
    background: rgba(106, 171, 194, 0.1);
}

.payment-highlight {
    margin-top: 8px;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.pix-badge {
    background: linear-gradient(135deg, #00a650, #00d4aa);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.qr-info {
    background: rgba(106, 171, 194, 0.2);
    color: var(--accent);
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.payment-benefits {
    margin-top: 16px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
}

.benefit-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    font-size: 0.85rem;
    color: var(--muted);
}

.benefit-icon {
    font-size: 1rem;
}

.pix-help {
    margin-top: 16px;
    text-align: center;
}

.pix-help-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: rgba(106, 171, 194, 0.1);
    color: var(--accent);
    text-decoration: none;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid rgba(106, 171, 194, 0.2);
}

.pix-help-link:hover {
    background: rgba(106, 171, 194, 0.2);
    color: var(--accent);
    text-decoration: none;
    transform: translateY(-1px);
}

.help-icon {
    font-size: 1rem;
}

.payment-icon {
    font-size: 2rem;
}

.payment-info h4 {
    margin: 0 0 4px 0;
    color: var(--text);
}

.payment-info p {
    margin: 0;
    color: var(--muted);
    font-size: 0.9rem;
}

.checkout-actions {
    display: flex;
    gap: 16px;
    margin-top: 30px;
}

.btn-secondary {
    flex: 1;
    padding: 14px 24px;
    background: transparent;
    border: 1px solid rgba(255,255,255,.2);
    color: var(--text);
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: rgba(255,255,255,.05);
    border-color: var(--accent);
}

.btn-primary {
    flex: 2;
    padding: 14px 24px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    border: none;
    color: white;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(106, 171, 194, 0.3);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-icon {
    font-size: 1.2rem;
}

/* Responsivo */
@media (max-width: 768px) {
    .checkout-content { grid-template-columns: 1fr; gap: 20px; }
    .product-summary { position: static; }
    .payment-and-actions { margin-top: 10px; }
    .checkout-actions { flex-direction: column; }
    .btn-secondary, .btn-primary { flex: 1; }
}
</style>

<style>
.btn-primary {
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
