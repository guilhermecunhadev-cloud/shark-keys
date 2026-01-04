# 💳 Integração Mercado Pago - $7keys (SEM CÓDIGO)

## 📋 Pré-requisitos

1. **Conta Mercado Pago criada** ✅
2. **Conta verificada** (pode ser de menor com autorização)
3. **Certificado SSL** no seu domínio (obrigatório para produção)

## 🔧 Configuração Inicial (SEM APLICAÇÃO)

### 1. Usar Link de Pagamento (Mais Simples)

**Esta é a opção mais fácil para menores de idade!**

1. Acesse sua conta Mercado Pago
2. Vá em "Ferramentas" → "Link de Pagamento"
3. Crie links para cada produto

### 2. Configurar Links de Pagamento

**OPÇÃO 1: Link de Pagamento Simples (Recomendado)**

1. **Acesse sua conta Mercado Pago**
2. **Vá em "Ferramentas" → "Link de Pagamento"**
3. **Para cada produto, crie um link:**
   - Nome: "Key Steam - [Nome do Jogo]"
   - Preço: R$ [valor]
   - Descrição: "Key Steam válida para região Brasil"
   - Copie o link gerado

**OPÇÃO 2: Checkout Pro (Mais Profissional)**

1. **Acesse "Ferramentas" → "Checkout Pro"**
2. **Configure as URLs de retorno:**
   - Sucesso: `https://seudominio.com/pages/success.php`
   - Falha: `https://seudominio.com/pages/failure.php`
   - Pendente: `https://seudominio.com/pages/pending.php`

## 🛠️ Implementação Técnica (SEM CÓDIGO COMPLEXO)

### 1. Método 1: Links de Pagamento Simples

**Para cada produto, você criará um link no Mercado Pago e usará diretamente no site.**

**Passo 1: Criar Links no Mercado Pago**

1. **Acesse sua conta Mercado Pago**
2. **Vá em "Ferramentas" → "Link de Pagamento"**
3. **Para cada produto, crie um link:**

```
Produto: Key Steam - Cyberpunk 2077
Preço: R$ 45,00
Descrição: Key Steam válida para região Brasil
Link gerado: https://mpago.la/2abc123def
```

**Passo 2: Adicionar Links ao Banco de Dados**

Adicione uma coluna `payment_link` na tabela `products`:

```sql
ALTER TABLE products ADD COLUMN payment_link VARCHAR(500) NULL;
```

**Passo 3: Atualizar Produtos com Links**

```sql
UPDATE products SET payment_link = 'https://mpago.la/2abc123def' WHERE id = 1;
UPDATE products SET payment_link = 'https://mpago.la/2def456ghi' WHERE id = 2;
-- Continue para todos os produtos
```

**Passo 4: Modificar Página de Produtos**

Atualize `pages/products.php` para incluir botão de compra:

```php
// No arquivo pages/products.php, adicione este botão em cada produto:

function renderProductCard($product) {
    $finalPrice = $product['price'] * (1 - $product['promo_percent']/100);
    $hasDiscount = $product['promo_percent'] > 0;
    
    echo '<div class="product-card">';
    echo '<div class="product-image">';
    echo '<img src="' . ($product['image'] ?: base_url('assets/img/placeholder.svg')) . '" alt="' . htmlspecialchars($product['name']) . '">';
    if ($hasDiscount) {
        echo '<div class="discount-badge">-' . $product['promo_percent'] . '%</div>';
    }
    echo '</div>';
    
    echo '<div class="product-info">';
    echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
    echo '<p class="product-description">' . htmlspecialchars($product['description']) . '</p>';
    
    echo '<div class="product-price">';
    if ($hasDiscount) {
        echo '<span class="old-price">R$ ' . number_format($product['price'], 2, ',', '.') . '</span>';
    }
    echo '<span class="current-price">R$ ' . number_format($finalPrice, 2, ',', '.') . '</span>';
    echo '</div>';
    
    // BOTÃO DE COMPRA COM LINK DO MERCADO PAGO
    if ($product['payment_link']) {
        echo '<a href="' . $product['payment_link'] . '" target="_blank" class="buy-btn">';
        echo '<span class="btn-icon">🛒</span>';
        echo '<span>Comprar Agora</span>';
        echo '</a>';
    } else {
        echo '<button class="buy-btn disabled" disabled>';
        echo '<span class="btn-icon">⏳</span>';
        echo '<span>Em Breve</span>';
        echo '</button>';
    }
    
    echo '</div>';
    echo '</div>';
}
```

**Passo 5: Adicionar CSS para o Botão de Compra**

Adicione este CSS no arquivo `assets/css/styles.css`:

```css
.buy-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #00a650, #00d4aa);
    color: white;
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    width: 100%;
    justify-content: center;
    margin-top: 16px;
}

.buy-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 166, 80, 0.3);
    color: white;
    text-decoration: none;
}

.buy-btn.disabled {
    background: #666;
    cursor: not-allowed;
    opacity: 0.6;
}

.buy-btn.disabled:hover {
    transform: none;
    box-shadow: none;
}

.btn-icon {
    font-size: 16px;
}
```

### 2. Método 2: Checkout Pro (Mais Profissional)

**Para uma experiência mais integrada, use o Checkout Pro:**

**Passo 1: Configurar Checkout Pro no Mercado Pago**

1. **Acesse sua conta Mercado Pago**
2. **Vá em "Ferramentas" → "Checkout Pro"**
3. **Configure as URLs de retorno:**
   - Sucesso: `https://seudominio.com/pages/success.php`
   - Falha: `https://seudominio.com/pages/failure.php`
   - Pendente: `https://seudominio.com/pages/pending.php`

**Passo 2: Criar Página de Checkout Simples**

Crie `pages/checkout.php`:

```php
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="checkout-page">
    <div class="checkout-container">
        <h1>💳 Finalizar Compra</h1>
        
        <div class="checkout-info">
            <div class="info-card">
                <h3>🛡️ Compra Segura</h3>
                <p>Seus dados são protegidos pelo Mercado Pago</p>
            </div>
            
            <div class="info-card">
                <h3>⚡ Entrega Instantânea</h3>
                <p>Receba sua key imediatamente após o pagamento</p>
            </div>
            
            <div class="info-card">
                <h3>🔄 Garantia Total</h3>
                <p>Reembolso garantido para keys inválidas</p>
            </div>
        </div>
        
        <div class="payment-options">
            <h3>Escolha seu método de pagamento:</h3>
            
            <div class="payment-methods">
                <a href="https://mpago.la/SEU_LINK_AQUI" target="_blank" class="payment-method">
                    <span class="method-icon">💳</span>
                    <span class="method-name">Mercado Pago</span>
                    <span class="method-desc">PIX, Cartão, Boleto</span>
                </a>
            </div>
            
            <div class="payment-benefits">
                <p>✅ PIX com desconto</p>
                <p>✅ Cartão de crédito/débito</p>
                <p>✅ Boleto bancário</p>
                <p>✅ Parcelamento em até 12x</p>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.checkout-container h1 {
    text-align: center;
    margin-bottom: 30px;
    color: var(--text);
}

.checkout-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.info-card {
    background: var(--card);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-4px);
    border-color: rgba(124, 58, 237, 0.2);
}

.info-card h3 {
    margin-bottom: 12px;
    color: var(--accent);
}

.info-card p {
    color: var(--muted);
    line-height: 1.5;
}

.payment-options {
    background: var(--card);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
}

.payment-options h3 {
    margin-bottom: 20px;
    color: var(--text);
    text-align: center;
}

.payment-methods {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
}

.payment-method {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #00a650, #00d4aa);
    color: white;
    text-decoration: none;
    padding: 24px 32px;
    border-radius: 16px;
    transition: all 0.3s ease;
    min-width: 200px;
}

.payment-method:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 35px rgba(0, 166, 80, 0.3);
    color: white;
    text-decoration: none;
}

.method-icon {
    font-size: 32px;
}

.method-name {
    font-size: 18px;
    font-weight: 600;
}

.method-desc {
    font-size: 14px;
    opacity: 0.9;
}

.payment-benefits {
    text-align: center;
    background: rgba(0, 166, 80, 0.1);
    border-radius: 12px;
    padding: 20px;
}

.payment-benefits p {
    margin: 8px 0;
    color: var(--muted);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```

### 3. Criar Páginas de Retorno

**pages/success.php:**
```php
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="success-page">
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1>Pagamento Aprovado!</h1>
        <p>Sua compra foi processada com sucesso.</p>
        <p>Você receberá os produtos por email em alguns minutos.</p>
        
        <div class="success-actions">
            <a href="<?= base_url('pages/products.php') ?>" class="btn-primary">
                Continuar Comprando
            </a>
            <a href="https://discord.gg/9PedcZMnZq" target="_blank" class="btn-secondary">
                Suporte no Discord
            </a>
        </div>
    </div>
</div>

<style>
.success-page {
    max-width: 600px;
    margin: 0 auto;
    padding: 40px 20px;
    text-align: center;
}

.success-container {
    background: var(--card);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 40px;
}

.success-icon {
    font-size: 64px;
    margin-bottom: 20px;
}

.success-container h1 {
    color: var(--accent);
    margin-bottom: 16px;
}

.success-container p {
    color: var(--muted);
    margin-bottom: 12px;
}

.success-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-top: 30px;
}

.btn-primary, .btn-secondary {
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: white;
}

.btn-secondary {
    background: transparent;
    color: var(--accent);
    border: 2px solid var(--accent);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```

**pages/failure.php:**
```php
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="failure-page">
    <div class="failure-container">
        <div class="failure-icon">❌</div>
        <h1>Pagamento Não Aprovado</h1>
        <p>Houve um problema com seu pagamento.</p>
        <p>Tente novamente ou entre em contato conosco.</p>
        
        <div class="failure-actions">
            <a href="<?= base_url('pages/products.php') ?>" class="btn-primary">
                Tentar Novamente
            </a>
            <a href="https://discord.gg/9PedcZMnZq" target="_blank" class="btn-secondary">
                Suporte no Discord
            </a>
        </div>
    </div>
</div>

<style>
.failure-page {
    max-width: 600px;
    margin: 0 auto;
    padding: 40px 20px;
    text-align: center;
}

.failure-container {
    background: var(--card);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 40px;
}

.failure-icon {
    font-size: 64px;
    margin-bottom: 20px;
}

.failure-container h1 {
    color: #ef4444;
    margin-bottom: 16px;
}

.failure-container p {
    color: var(--muted);
    margin-bottom: 12px;
}

.failure-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-top: 30px;
}

.btn-primary, .btn-secondary {
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: white;
}

.btn-secondary {
    background: transparent;
    color: var(--accent);
    border: 2px solid var(--accent);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```

## 🚀 Implementação Passo a Passo

### **MÉTODO 1: Links de Pagamento (Mais Simples)**

1. **Acesse sua conta Mercado Pago**
2. **Vá em "Ferramentas" → "Link de Pagamento"**
3. **Para cada produto, crie um link:**
   - Nome: "Key Steam - [Nome do Jogo]"
   - Preço: R$ [valor]
   - Descrição: "Key Steam válida para região Brasil"
   - Copie o link gerado (ex: `https://mpago.la/2abc123def`)

4. **Adicione coluna no banco:**
```sql
ALTER TABLE products ADD COLUMN payment_link VARCHAR(500) NULL;
```

5. **Atualize produtos com links:**
```sql
UPDATE products SET payment_link = 'https://mpago.la/2abc123def' WHERE id = 1;
UPDATE products SET payment_link = 'https://mpago.la/2def456ghi' WHERE id = 2;
```

6. **Modifique a página de produtos** para incluir botão de compra

### **MÉTODO 2: Checkout Pro (Mais Profissional)**

1. **Acesse "Ferramentas" → "Checkout Pro"**
2. **Configure URLs de retorno:**
   - Sucesso: `https://seudominio.com/pages/success.php`
   - Falha: `https://seudominio.com/pages/failure.php`
   - Pendente: `https://seudominio.com/pages/pending.php`

3. **Use o código fornecido** para criar páginas de checkout

## 🔒 Configurações de Segurança

### 1. HTTPS Obrigatório
- Use Let's Encrypt (gratuito) ou certificado comercial
- Obrigatório para funcionar com Mercado Pago

### 2. Backup Regular
- Faça backup do banco de dados
- Mantenha cópias dos arquivos importantes

## 📊 Monitoramento

### 1. Acompanhar Vendas
- Acesse sua conta Mercado Pago
- Vá em "Vendas" para ver todas as transações
- Configure notificações por email

### 2. Logs Simples
```php
// Criar tabela para logs básicos
CREATE TABLE payment_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    payment_link VARCHAR(500),
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🚀 Deploy em Produção

### 1. Checklist Pré-Deploy
- [ ] Certificado SSL instalado
- [ ] Links de pagamento criados
- [ ] Páginas de retorno configuradas
- [ ] Testes realizados
- [ ] Backup do banco

### 2. Configurações Finais
- Configure URLs de retorno no Mercado Pago
- Teste todos os links
- Verifique se as páginas carregam corretamente

## 📞 Suporte

- **Discord:** https://discord.gg/9PedcZMnZq
- **Mercado Pago:** Central de ajuda na sua conta
- **Documentação:** https://www.mercadopago.com.br/developers

## ⚠️ Importante

1. **Sempre** use HTTPS em produção
2. **Teste** todos os links antes de ir ao ar
3. **Monitore** as vendas na sua conta Mercado Pago
4. **Mantenha** backups regulares
5. **Configure** notificações por email

---

## 🎯 **RESUMO PARA MENORES DE IDADE:**

### **OPÇÃO MAIS FÁCIL:**
1. Crie links de pagamento no Mercado Pago
2. Adicione os links no banco de dados
3. Modifique a página de produtos
4. Configure HTTPS
5. Teste e publique!

### **VANTAGENS:**
- ✅ Não precisa criar aplicação
- ✅ Não precisa de conhecimento técnico avançado
- ✅ Funciona imediatamente
- ✅ Mercado Pago gerencia tudo
- ✅ Ideal para menores de idade

## 📧 Sistema de Entrega por Email

### **Como Funciona:**
1. **Cliente compra** via link do Mercado Pago
2. **Você confirma** o pagamento no painel admin
3. **Sistema envia** automaticamente a key/conta por email
4. **Cliente recebe** produto instantaneamente

### **Configuração do Email:**

**Passo 1: Configurar Email**
```php
// Edite config/email.php
return [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'seuemail@gmail.com',
    'smtp_password' => 'suasenhaapp', // Senha do app, não a normal
    'smtp_encryption' => 'tls',
    'from_email' => 'seuemail@gmail.com',
    'from_name' => '$7keys Store',
    'reply_to' => 'suporte@7keys.com'
];
```

**Passo 2: Configurar Gmail (Recomendado)**
1. Ative a verificação em 2 etapas
2. Gere uma senha de app
3. Use a senha de app no config

**Passo 3: Processo de Entrega**
1. Cliente compra via Mercado Pago
2. Acesse `admin/confirm_payments.php`
3. Confirme o pagamento
4. Acesse `delivery/process_payment.php?auto=1`
5. Sistema envia email automaticamente

### **Templates de Email Incluídos:**
- ✅ **Email para Keys:** Design profissional com instruções
- ✅ **Email para Contas:** Dados completos da conta
- ✅ **Responsivo:** Funciona em mobile
- ✅ **Branding:** Cores e logo da $7keys

### **Automação Opcional:**
```bash
# Criar cron job para processar automaticamente (opcional)
# Roda a cada 5 minutos
*/5 * * * * curl -s https://seudominio.com/delivery/process_payment.php?auto=1
```

**Próximos Passos:**
1. Crie seus links de pagamento
2. Configure o banco de dados
3. Configure o email
4. Teste localmente
5. Configure HTTPS
6. Publique seu site!
