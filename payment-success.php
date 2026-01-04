<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="success-container">
    <div class="success-icon">🎉</div>
    <h1>Pagamento Confirmado!</h1>
    <p>Sua compra foi processada com sucesso</p>
    
    <div class="success-details">
        <div class="key-display">
            <h3>Sua Key Steam:</h3>
            <div class="key-code">
                <code><?= htmlspecialchars($_GET['key'] ?? 'N/A') ?></code>
                <button onclick="copyKey()" class="copy-btn">📋 Copiar</button>
            </div>
        </div>
        
        <div class="order-info">
            <h3>Informações do Pedido:</h3>
            <p><strong>Pedido #<?= htmlspecialchars($_GET['order'] ?? 'N/A') ?></strong></p>
            <p>Data: <?= date('d/m/Y H:i') ?></p>
        </div>
    </div>
    
    <div class="success-actions">
        <a href="<?= base_url('pages/account.php') ?>" class="btn-primary">Ver Histórico</a>
        <a href="<?= base_url('pages/products.php') ?>" class="btn-secondary">Continuar Comprando</a>
    </div>
</div>

<style>
.success-container {
    max-width: 600px;
    margin: 40px auto;
    text-align: center;
    background: var(--card);
    border-radius: 20px;
    padding: 40px;
    border: 1px solid rgba(255,255,255,.06);
    box-shadow: var(--shadow);
}

.success-icon {
    font-size: 80px;
    margin-bottom: 20px;
    animation: bounce 1s ease infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-20px); }
    60% { transform: translateY(-10px); }
}

.success-container h1 {
    color: var(--success);
    margin-bottom: 10px;
    font-size: 32px;
}

.success-details {
    margin: 30px 0;
    text-align: left;
}

.key-display, .order-info {
    background: rgba(255,255,255,.05);
    border-radius: 12px;
    padding: 20px;
    margin: 15px 0;
}

.key-code {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.key-code code {
    background: rgba(0,0,0,.3);
    padding: 10px 15px;
    border-radius: 8px;
    font-family: monospace;
    font-size: 16px;
    flex: 1;
    word-break: break-all;
}

.copy-btn {
    background: var(--accent);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.copy-btn:hover {
    background: var(--accent-2);
    transform: scale(1.05);
}

.success-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .success-actions {
        flex-direction: column;
    }
    
    .key-code {
        flex-direction: column;
    }
}
</style>

<script>
function copyKey() {
    const key = '<?= htmlspecialchars($_GET['key'] ?? '') ?>';
    navigator.clipboard.writeText(key).then(function() {
        alert('Key copiada para a área de transferência!');
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>