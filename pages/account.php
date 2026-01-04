<?php require_once __DIR__ . '/../includes/header.php'; verify_csrf(); ?>
<?php if (!current_user()) { header('Location: '.base_url('auth/login.php')); exit; } ?>

<div class="profile-container">
  <div class="profile-header">
    <div class="profile-avatar">
      <div class="avatar-circle">
        <?= strtoupper(substr(current_user()['name'], 0, 1)) ?>
      </div>
    </div>
    <div class="profile-info">
      <h1><?= htmlspecialchars(current_user()['name']) ?></h1>
      <p><?= htmlspecialchars(current_user()['email']) ?></p>
      <div class="profile-stats">
        <?php
        $uid = (int)current_user()['id'];
        $totalOrders = db()->prepare('SELECT COUNT(*) as count FROM orders WHERE user_id=?');
        $totalOrders->execute([$uid]);
        $totalOrders = $totalOrders->fetch()['count'];
        
        $totalSpent = db()->prepare('SELECT SUM(total) as total FROM orders WHERE user_id=?');
        $totalSpent->execute([$uid]);
        $totalSpent = $totalSpent->fetch()['total'] ?? 0;
        ?>
        <div class="stat">
          <span class="stat-number"><?= $totalOrders ?></span>
          <span class="stat-label">Pedidos</span>
        </div>
        <div class="stat">
          <span class="stat-number">R$ <?= number_format($totalSpent,2,',','.') ?></span>
          <span class="stat-label">Total Gasto</span>
        </div>
      </div>
    </div>
  </div>

  <div class="profile-tabs">
    <button class="tab-btn active" onclick="showTab('orders')">Pedidos</button>
    <button class="tab-btn" onclick="showTab('profile')">Perfil</button>
    <button class="tab-btn" onclick="showTab('settings')">Configurações</button>
  </div>

  <div class="tab-content">
    <div id="orders-tab" class="tab-pane active">
      <h3>Histórico de compras</h3>
      <?php
      $orders = db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
      $orders->execute([$uid]);
      $orders = $orders->fetchAll();
      ?>

      <?php if (empty($orders)): ?>
        <div class="empty-state">
          <div class="empty-icon">→</div>
          <h3>Nenhum pedido encontrado</h3>
          <p>Você ainda não fez nenhuma compra</p>
          <a href="<?= base_url('pages/products.php') ?>" class="btn-primary">Ver Produtos</a>
        </div>
      <?php else: ?>
        <?php foreach ($orders as $o): ?>
          <div class="order-card">
            <div class="order-header">
              <div class="order-info">
                <h4>Pedido #<?= $o['id'] ?></h4>
                <p class="order-date"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></p>
                <div class="order-status status-<?= $o['status'] ?>">
                  <?php
                  $statusLabels = [
                    'pending' => '⏳ Pendente',
                    'paid' => '✅ Pago',
                    'delivered' => '📦 Entregue',
                    'cancelled' => '❌ Cancelado'
                  ];
                  echo $statusLabels[$o['status']] ?? $o['status'];
                  ?>
                </div>
                <?php if ($o['payment_method']): ?>
                  <p class="payment-method">💳 <?= ucfirst($o['payment_method']) ?></p>
                <?php endif; ?>
              </div>
              <div class="order-total">
                <span class="total-label">Total</span>
                <span class="total-value">R$ <?= number_format((float)$o['total'],2,',','.') ?></span>
              </div>
            </div>
            
            <?php
              $items = db()->prepare('SELECT oi.*, p.title, p.image, p.description, pk.cd_key FROM order_items oi JOIN products p ON p.id=oi.product_id LEFT JOIN product_keys pk ON pk.id=oi.key_id WHERE oi.order_id=?');
              $items->execute([$o['id']]);
              $items = $items->fetchAll();
            ?>
            
            <div class="order-summary">
              <h5>📋 Resumo da Compra</h5>
              <div class="summary-details">
                <div class="summary-item">
                  <span class="summary-label">Cliente:</span>
                  <span class="summary-value"><?= htmlspecialchars($o['customer_name']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Email:</span>
                  <span class="summary-value"><?= htmlspecialchars($o['customer_email']) ?></span>
                </div>
                <?php if ($o['customer_phone']): ?>
                <div class="summary-item">
                  <span class="summary-label">Telefone:</span>
                  <span class="summary-value"><?= htmlspecialchars($o['customer_phone']) ?></span>
                </div>
                <?php endif; ?>
                <div class="summary-item">
                  <span class="summary-label">Produtos:</span>
                  <span class="summary-value"><?= count($items) ?> item(s)</span>
                </div>
              </div>
            </div>
            
            <div class="order-items">
              <h5>🎮 Produtos Entregues</h5>
              <?php foreach($items as $it): ?>
                <div class="order-item">
                  <div class="item-image">
                    <img src="<?= htmlspecialchars($it['image'] ?: base_url('assets/img/placeholder.jpg')) ?>" alt="<?= htmlspecialchars($it['title']) ?>">
                  </div>
                  <div class="item-info">
                    <h6><?= htmlspecialchars($it['title']) ?></h6>
                    <?php if ($it['description']): ?>
                      <p class="item-description"><?= htmlspecialchars(substr($it['description'], 0, 100)) ?><?= strlen($it['description']) > 100 ? '...' : '' ?></p>
                    <?php endif; ?>
                    <p class="item-price">R$ <?= number_format((float)$it['price'],2,',','.') ?></p>
                  </div>
                  <div class="item-key">
                    <?php if ($it['cd_key']): ?>
                      <div class="key-container">
                        <label>🔑 Chave do Produto:</label>
                        <div class="key-display">
                          <code><?= htmlspecialchars($it['cd_key']) ?></code>
                          <button onclick="copyKey('<?= htmlspecialchars($it['cd_key']) ?>')" class="copy-key-btn" title="Copiar chave">
                            📋
                          </button>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="no-key">
                        <span class="no-key-text">⏳ Chave não disponível</span>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div id="profile-tab" class="tab-pane">
      <h3>Informações do Perfil</h3>
      <div class="profile-form">
        <div class="form-group">
          <label>Nome</label>
          <input type="text" value="<?= htmlspecialchars(current_user()['name']) ?>" readonly>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" value="<?= htmlspecialchars(current_user()['email']) ?>" readonly>
        </div>
        <div class="form-group">
          <label>Membro desde</label>
          <input type="text" value="<?= date('d/m/Y', strtotime(current_user()['created_at'])) ?>" readonly>
        </div>
      </div>
    </div>

    <div id="settings-tab" class="tab-pane">
      <h3>Configurações</h3>
      <div class="settings-grid">
        <div class="setting-card">
          <h4>🎨 Tema</h4>
          <p>Escolha entre tema claro ou escuro</p>
          <button id="themeToggle" class="btn-secondary">Alternar Tema</button>
        </div>
        <div class="setting-card">
          <h4>🔔 Notificações</h4>
          <p>Receba atualizações sobre seus pedidos</p>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
          </label>
        </div>
        <div class="setting-card">
          <h4>🔒 Segurança</h4>
          <p>Altere sua senha periodicamente</p>
          <button class="btn-secondary">Alterar Senha</button>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.profile-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
}

.profile-header {
  display: flex;
  gap: 20px;
  align-items: center;
  background: var(--card);
  border-radius: 20px;
  padding: 30px;
  margin-bottom: 30px;
  border: 1px solid rgba(255,255,255,.06);
  box-shadow: var(--shadow);
}

.avatar-circle {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  font-weight: bold;
  color: white;
  box-shadow: 0 8px 20px rgba(106,171,194,.3);
}

.profile-info h1 {
  margin: 0 0 5px;
  color: var(--text);
}

.profile-info p {
  margin: 0 0 15px;
  color: var(--muted);
}

.profile-stats {
  display: flex;
  gap: 30px;
}

.stat {
  text-align: center;
}

.stat-number {
  display: block;
  font-size: 24px;
  font-weight: bold;
  color: var(--accent);
}

.stat-label {
  font-size: 14px;
  color: var(--muted);
}

.profile-tabs {
  display: flex;
  gap: 10px;
  margin-bottom: 30px;
  background: var(--card);
  border-radius: 12px;
  padding: 8px;
  border: 1px solid rgba(255,255,255,.06);
}

.tab-btn {
  flex: 1;
  padding: 12px 20px;
  border: none;
  background: transparent;
  color: var(--muted);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 500;
}

.tab-btn.active {
  background: var(--accent);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(106,171,194,.3);
}

.tab-btn:hover:not(.active) {
  background: rgba(255,255,255,.05);
  color: var(--text);
}

.tab-content {
  position: relative;
  min-height: 400px;
}

.tab-pane {
  display: none;
  animation: fadeIn 0.3s ease;
}

.tab-pane.active {
  display: block;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.order-card {
  background: var(--card);
  border-radius: 16px;
  padding: 20px;
  margin: 15px 0;
  border: 1px solid rgba(255,255,255,.06);
  transition: all 0.3s ease;
}

.order-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0,0,0,.1);
}

.order-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid rgba(255,255,255,.06);
}

.order-info h4 {
  margin: 0 0 5px;
  color: var(--text);
}

.order-date {
  margin: 0;
  color: var(--muted);
  font-size: 14px;
}

.order-total {
  text-align: right;
}

.total-label {
  display: block;
  font-size: 12px;
  color: var(--muted);
  margin-bottom: 5px;
}

.total-value {
  font-size: 24px;
  font-weight: bold;
  color: var(--success);
}

.order-status {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  margin: 8px 0;
}

.status-pending {
  background: rgba(255, 193, 7, 0.2);
  color: #ffc107;
  border: 1px solid rgba(255, 193, 7, 0.3);
}

.status-paid {
  background: rgba(34, 197, 94, 0.2);
  color: #22c55e;
  border: 1px solid rgba(34, 197, 94, 0.3);
}

.status-delivered {
  background: rgba(59, 130, 246, 0.2);
  color: #3b82f6;
  border: 1px solid rgba(59, 130, 246, 0.3);
}

.status-cancelled {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.3);
}

.payment-method {
  margin: 5px 0 0 0;
  font-size: 12px;
  color: var(--muted);
}

.order-summary {
  background: rgba(255,255,255,.03);
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 20px;
  border: 1px solid rgba(255,255,255,.06);
}

.order-summary h5 {
  margin: 0 0 12px;
  color: var(--text);
  font-size: 14px;
  font-weight: 600;
}

.summary-details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 8px;
}

.summary-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 4px 0;
}

.summary-label {
  font-size: 12px;
  color: var(--muted);
  font-weight: 500;
}

.summary-value {
  font-size: 12px;
  color: var(--text);
  font-weight: 600;
}

.order-items h5 {
  margin: 0 0 16px;
  color: var(--text);
  font-size: 14px;
  font-weight: 600;
}

.order-items {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.order-item {
  display: flex;
  align-items: flex-start;
  gap: 16px;
  padding: 16px;
  background: rgba(255,255,255,.03);
  border-radius: 12px;
  border: 1px solid rgba(255,255,255,.06);
  transition: all 0.3s ease;
}

.order-item:hover {
  background: rgba(255,255,255,.05);
  transform: translateY(-1px);
}

.item-image {
  flex-shrink: 0;
  width: 60px;
  height: 60px;
  border-radius: 8px;
  overflow: hidden;
  background: rgba(255,255,255,.05);
}

.item-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.item-info {
  flex: 1;
  min-width: 0;
}

.item-info h6 {
  margin: 0 0 8px;
  color: var(--text);
  font-size: 16px;
  font-weight: 600;
}

.item-description {
  margin: 0 0 8px;
  color: var(--muted);
  font-size: 12px;
  line-height: 1.4;
}

.item-price {
  margin: 0;
  color: var(--success);
  font-size: 14px;
  font-weight: 600;
}

.item-key {
  flex-shrink: 0;
  min-width: 200px;
}

.key-container {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.key-container label {
  font-size: 12px;
  color: var(--muted);
  font-weight: 500;
  margin: 0;
}

.key-display {
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(0,0,0,.3);
  border-radius: 8px;
  padding: 8px;
}

.key-display code {
  flex: 1;
  background: transparent;
  padding: 0;
  border-radius: 0;
  font-family: monospace;
  font-size: 11px;
  color: var(--text);
  word-break: break-all;
}

.no-key {
  text-align: center;
  padding: 12px;
  background: rgba(255, 193, 7, 0.1);
  border-radius: 8px;
  border: 1px solid rgba(255, 193, 7, 0.2);
}

.no-key-text {
  font-size: 12px;
  color: #ffc107;
  font-weight: 500;
}

.item-key code {
  background: rgba(0,0,0,.3);
  padding: 5px 10px;
  border-radius: 6px;
  font-family: monospace;
  font-size: 12px;
}

.copy-key-btn {
  background: var(--accent);
  border: none;
  padding: 6px 8px;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 12px;
  color: white;
  min-width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.copy-key-btn:hover {
  background: var(--accent-2);
  transform: scale(1.05);
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: var(--muted);
}

.empty-icon {
  font-size: 64px;
  margin-bottom: 20px;
}

.profile-form {
  background: var(--card);
  border-radius: 16px;
  padding: 20px;
  border: 1px solid rgba(255,255,255,.06);
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: var(--muted);
  font-weight: 500;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,.08);
  background: rgba(255,255,255,.05);
  color: var(--text);
}

.settings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.setting-card {
  background: var(--card);
  border-radius: 16px;
  padding: 20px;
  border: 1px solid rgba(255,255,255,.06);
  transition: all 0.3s ease;
}

.setting-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0,0,0,.1);
}

.setting-card h4 {
  margin: 0 0 10px;
  color: var(--text);
}

.setting-card p {
  margin: 0 0 15px;
  color: var(--muted);
  font-size: 14px;
}

.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(255,255,255,.1);
  transition: .4s;
  border-radius: 24px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: var(--accent);
}

input:checked + .slider:before {
  transform: translateX(26px);
}

/* Responsivo Mobile */
@media (max-width: 768px) {
  .profile-container {
    padding: 20px 10px;
  }
  
  .profile-header {
    flex-direction: column;
    text-align: center;
    padding: 20px;
  }
  
  .profile-avatar {
    margin-bottom: 20px;
  }
  
  .avatar-circle {
    width: 80px;
    height: 80px;
    font-size: 32px;
  }
  
  .profile-info h1 {
    font-size: 24px;
    margin-bottom: 8px;
  }
  
  .profile-info p {
    font-size: 16px;
    margin-bottom: 20px;
  }
  
  .profile-stats {
    justify-content: center;
    gap: 20px;
  }
  
  .stat {
    text-align: center;
  }
  
  .stat-number {
    font-size: 20px;
  }
  
  .stat-label {
    font-size: 12px;
  }
  
  .profile-tabs {
    flex-direction: column;
    gap: 8px;
    margin: 20px 0;
  }
  
  .tab-btn {
    width: 100%;
    padding: 12px 16px;
    font-size: 16px;
  }
  
  .tab-content {
    padding: 20px 0;
  }
  
  .order-card {
    padding: 16px;
  }
  
  .order-header {
    flex-direction: column;
    gap: 12px;
    text-align: left;
  }
  
  .order-total {
    text-align: left;
  }
  
  .total-value {
    font-size: 20px;
  }
  
  .summary-details {
    grid-template-columns: 1fr;
    gap: 6px;
  }
  
  .order-items {
    gap: 12px;
  }
  
  .order-item {
    flex-direction: column;
    gap: 12px;
    padding: 12px;
    text-align: center;
  }
  
  .item-image {
    align-self: center;
    width: 80px;
    height: 80px;
  }
  
  .item-info h6 {
    font-size: 14px;
  }
  
  .item-description {
    font-size: 11px;
  }
  
  .item-key {
    min-width: auto;
    width: 100%;
  }
  
  .key-display {
    flex-direction: column;
    gap: 8px;
  }
  
  .key-display code {
    text-align: center;
    font-size: 10px;
  }
  
  .form-group {
    margin-bottom: 16px;
  }
  
  .form-group label {
    font-size: 14px;
  }
  
  .form-group input,
  .form-group textarea {
    padding: 12px;
    font-size: 16px;
  }
  
  .btn {
    padding: 12px 24px;
    font-size: 16px;
  }
}

@media (max-width: 480px) {
  .profile-container {
    padding: 15px 8px;
  }
  
  .profile-header {
    padding: 15px;
  }
  
  .avatar-circle {
    width: 60px;
    height: 60px;
    font-size: 24px;
  }
  
  .profile-info h1 {
    font-size: 20px;
  }
  
  .profile-info p {
    font-size: 14px;
  }
  
  .profile-stats {
    gap: 15px;
  }
  
  .stat-number {
    font-size: 18px;
  }
  
  .stat-label {
    font-size: 11px;
  }
  
  .tab-btn {
    padding: 10px 14px;
    font-size: 14px;
  }
  
  .order-card {
    padding: 12px;
  }
  
  .order-item {
    padding: 10px;
  }
  
  .order-item h4 {
    font-size: 13px;
  }
  
  .order-item p {
    font-size: 11px;
  }
  
  .order-total {
    font-size: 14px;
  }
  
  .form-group input,
  .form-group textarea {
    padding: 10px;
    font-size: 14px;
  }
  
  .btn {
    padding: 10px 20px;
    font-size: 14px;
  }
}
</style>

<script>
function showTab(tabName) {
  // Remove active class from all tabs and panes
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
  
  // Add active class to clicked tab and corresponding pane
  event.target.classList.add('active');
  document.getElementById(tabName + '-tab').classList.add('active');
  
  // Smooth scroll to top of tab content
  document.querySelector('.tab-content').scrollIntoView({ behavior: 'smooth' });
}

function copyKey(key) {
  navigator.clipboard.writeText(key).then(function() {
    // Criar notificação visual
    const notification = document.createElement('div');
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--success);
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 600;
      z-index: 1000;
      animation: slideIn 0.3s ease;
    `;
    notification.textContent = '✅ Chave copiada!';
    document.body.appendChild(notification);
    
    // Remover após 3 segundos
    setTimeout(() => {
      notification.style.animation = 'slideOut 0.3s ease';
      setTimeout(() => {
        document.body.removeChild(notification);
      }, 300);
    }, 3000);
  }).catch(function() {
    // Fallback para navegadores mais antigos
    const textArea = document.createElement('textarea');
    textArea.value = key;
    document.body.appendChild(textArea);
    textArea.select();
    document.execCommand('copy');
    document.body.removeChild(textArea);
    alert('Chave copiada para a área de transferência!');
  });
}

// Adicionar animações CSS
const style = document.createElement('style');
style.textContent = `
  @keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  @keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
  }
`;
document.head.appendChild(style);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>