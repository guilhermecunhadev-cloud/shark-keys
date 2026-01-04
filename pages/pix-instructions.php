<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="pix-instructions-page">
    <div class="container">
        <div class="header">
            <div class="icon">💳</div>
            <h1>Como Pagar com PIX</h1>
            <p>Pagamento instantâneo e seguro</p>
        </div>

        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Clique em "Pagar com PIX"</h3>
                    <p>Após preencher seus dados, clique no botão de pagamento</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Escolha PIX no Mercado Pago</h3>
                    <p>Na tela do Mercado Pago, selecione a opção PIX</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Escaneie o QR Code</h3>
                    <p>Use o app do seu banco para escanear o QR Code ou copie o código PIX</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Confirme o Pagamento</h3>
                    <p>Confirme no seu banco e aguarde a confirmação automática</p>
                </div>
            </div>
        </div>

        <div class="benefits">
            <h2>Vantagens do PIX</h2>
            <div class="benefits-grid">
                <div class="benefit">
                    <div class="benefit-icon">⚡</div>
                    <h3>Instantâneo</h3>
                    <p>Pagamento confirmado em segundos</p>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">💰</div>
                    <h3>Sem Taxa</h3>
                    <p>PIX é gratuito para pessoas físicas</p>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">🔒</div>
                    <h3>Seguro</h3>
                    <p>Protegido pelo Banco Central</p>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">📱</div>
                    <h3>Prático</h3>
                    <p>Use o app do seu banco</p>
                </div>
            </div>
        </div>

        <div class="supported-banks">
            <h2>Bancos que Suportam PIX</h2>
            <div class="banks-grid">
                <div class="bank">🏦 Banco do Brasil</div>
                <div class="bank">🏦 Caixa</div>
                <div class="bank">🏦 Bradesco</div>
                <div class="bank">🏦 Itaú</div>
                <div class="bank">🏦 Santander</div>
                <div class="bank">🏦 Nubank</div>
                <div class="bank">🏦 Inter</div>
                <div class="bank">🏦 PicPay</div>
                <div class="bank">🏦 Mercado Pago</div>
                <div class="bank">🏦 E mais de 800 bancos</div>
            </div>
        </div>

        <div class="actions">
            <a href="<?= base_url('pages/products.php') ?>" class="btn-primary">
                <span class="btn-icon">🛒</span>
                <span>Ver Produtos</span>
            </a>
            <a href="<?= base_url('index.php') ?>" class="btn-secondary">
                <span class="btn-icon">🏠</span>
                <span>Página Inicial</span>
            </a>
        </div>
    </div>
</div>

<style>
.pix-instructions-page {
    min-height: 100vh;
    background: var(--bg);
    padding: 40px 20px;
}

.container {
    max-width: 800px;
    margin: 0 auto;
}

.header {
    text-align: center;
    margin-bottom: 40px;
}

.header .icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.header h1 {
    color: var(--accent);
    margin-bottom: 10px;
    font-size: 2.5rem;
}

.header p {
    color: var(--muted);
    font-size: 1.2rem;
}

.steps {
    margin-bottom: 60px;
}

.step {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 30px;
    padding: 20px;
    background: var(--card);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.step-number {
    background: var(--accent);
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.step-content h3 {
    color: var(--text);
    margin-bottom: 8px;
    font-size: 1.3rem;
}

.step-content p {
    color: var(--muted);
    line-height: 1.6;
}

.benefits {
    margin-bottom: 60px;
}

.benefits h2 {
    text-align: center;
    color: var(--text);
    margin-bottom: 30px;
    font-size: 2rem;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.benefit {
    text-align: center;
    padding: 30px 20px;
    background: var(--card);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.benefit-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

.benefit h3 {
    color: var(--text);
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.benefit p {
    color: var(--muted);
    line-height: 1.5;
}

.supported-banks {
    margin-bottom: 60px;
}

.supported-banks h2 {
    text-align: center;
    color: var(--text);
    margin-bottom: 30px;
    font-size: 2rem;
}

.banks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.bank {
    padding: 15px 20px;
    background: var(--card);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
    color: var(--text);
    font-weight: 500;
}

.actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary, .btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(106, 171, 194, 0.3);
    color: white;
    text-decoration: none;
}

.btn-secondary {
    background: transparent;
    color: var(--accent);
    border: 2px solid var(--accent);
}

.btn-secondary:hover {
    background: var(--accent);
    color: white;
    text-decoration: none;
}

.btn-icon {
    font-size: 1.2rem;
}

@media (max-width: 768px) {
    .header h1 {
        font-size: 2rem;
    }
    
    .step {
        flex-direction: column;
        text-align: center;
    }
    
    .benefits-grid {
        grid-template-columns: 1fr;
    }
    
    .banks-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
    
    .actions {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
