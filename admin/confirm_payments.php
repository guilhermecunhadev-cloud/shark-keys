<?php
require_once __DIR__ . '/../src/bootstrap.php';

// Verificar se é admin
if (!current_user() || current_user()['role'] !== 'admin') {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

$pdo = db();

// Processar confirmação de pagamento
if ($_POST['action'] === 'confirm_payment') {
    $orderId = (int)$_POST['order_id'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = 'paid', updated_at = NOW() WHERE id = ?");
    $stmt->execute([$orderId]);
    
    header('Location: ' . base_url('admin/confirm_payments.php?success=1'));
    exit;
}

// Buscar pedidos pendentes
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email,
           GROUP_CONCAT(p.name SEPARATOR ', ') as products
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.status = 'pending'
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->execute();
$pendingOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Pagamentos - Sharkeys Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Confirmar Pagamentos</h1>
            <a href="<?= base_url('admin/dashboard.php') ?>" class="btn-secondary">← Voltar</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            Pagamento confirmado com sucesso!
        </div>
        <?php endif; ?>

        <div class="orders-grid">
            <?php if (empty($pendingOrders)): ?>
                <div class="empty-state">
                    <h3>🎉 Nenhum pagamento pendente!</h3>
                    <p>Todos os pedidos foram processados.</p>
                </div>
            <?php else: ?>
                <?php foreach ($pendingOrders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <h3>Pedido #<?= $order['id'] ?></h3>
                        <span class="order-status pending">Pendente</span>
                    </div>
                    
                    <div class="order-info">
                        <p><strong>Cliente:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
                        <p><strong>Produtos:</strong> <?= htmlspecialchars($order['products']) ?></p>
                        <p><strong>Total:</strong> R$ <?= number_format($order['total'], 2, ',', '.') ?></p>
                        <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    
                    <div class="order-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="confirm_payment">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" class="btn-primary" onclick="return confirm('Confirmar pagamento do pedido #<?= $order['id'] ?>?')">
                                Confirmar Pagamento
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="admin-actions">
            <a href="<?= base_url('delivery/process_payment.php?auto=1') ?>" class="btn-secondary" target="_blank">
                🔄 Processar Entregas
            </a>
            <a href="<?= base_url('admin/orders.php') ?>" class="btn-secondary">
                Ver Todos os Pedidos
            </a>
        </div>
    </div>

    <style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--accent);
    }

    .admin-header h1 {
        color: var(--text);
        margin: 0;
    }

    .orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .order-card {
        background: var(--card);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        border-color: rgba(106, 171, 194, 0.2);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .order-header h3 {
        color: var(--text);
        margin: 0;
    }

    .order-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .order-status.pending {
        background: #fef3c7;
        color: #d97706;
    }

    .order-info p {
        margin: 8px 0;
        color: var(--muted);
    }

    .order-actions {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .btn-primary, .btn-secondary {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(106, 171, 194, 0.3);
    }

    .btn-secondary {
        background: transparent;
        color: var(--accent);
        border: 2px solid var(--accent);
    }

    .btn-secondary:hover {
        background: var(--accent);
        color: white;
    }

    .admin-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--card);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .empty-state h3 {
        color: var(--accent);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--muted);
    }

    .alert {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    </style>
</body>
</html>
