<?php
/**
 * Script de instalação para InfinityFree
 * Execute este arquivo após fazer upload dos arquivos
 */

echo "<h1>🚀 Instalação Sharkeys Store - InfinityFree</h1>";

// Verificar se já foi instalado
if (file_exists('config/app.php') && !isset($_GET['force'])) {
    echo "<p>✅ O projeto já foi configurado!</p>";
    echo "<p><a href='index.php'>Ir para o site</a></p>";
    exit;
}

if ($_POST) {
    try {
        // Criar arquivo de configuração
        $config = [
            'app' => [
                'name' => 'Sharkeys Store',
                'base_url' => 'https://' . $_POST['domain'] . '.infinityfreeapp.com',
                'debug' => false
            ],
            'db' => [
                'host' => 'localhost',
                'port' => 3306,
                'name' => $_POST['db_name'],
                'user' => $_POST['db_user'],
                'pass' => $_POST['db_pass'],
                'charset' => 'utf8mb4'
            ],
            'mercadopago' => [
                'public_key' => $_POST['mp_public_key'],
                'access_token' => $_POST['mp_access_token'],
                'mode' => 'production',
                'webhook_url' => 'https://' . $_POST['domain'] . '.infinityfreeapp.com/webhook/mercadopago.php',
                'success_url' => 'https://' . $_POST['domain'] . '.infinityfreeapp.com/pages/success.php',
                'failure_url' => 'https://' . $_POST['domain'] . '.infinityfreeapp.com/pages/failure.php',
                'pending_url' => 'https://' . $_POST['domain'] . '.infinityfreeapp.com/pages/pending.php'
            ],
            'email' => [
                'smtp_host' => 'smtp.infinityfree.com',
                'smtp_port' => 587,
                'smtp_username' => 'noreply@' . $_POST['domain'] . '.infinityfreeapp.com',
                'smtp_password' => $_POST['email_pass'],
                'smtp_encryption' => 'tls',
                'from_email' => 'noreply@' . $_POST['domain'] . '.infinityfreeapp.com',
                'from_name' => 'Sharkeys Store',
                'reply_to' => 'suporte@' . $_POST['domain'] . '.infinityfreeapp.com'
            ]
        ];
        
        file_put_contents('config/app.php', '<?php return ' . var_export($config, true) . ';');
        
        // Testar conexão com banco
        $dsn = "mysql:host=localhost;dbname={$_POST['db_name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $_POST['db_user'], $_POST['db_pass']);
        
        // Importar schema
        $sql = file_get_contents('sql/schema.sql');
        $pdo->exec($sql);
        
        echo "<h2>✅ Instalação Concluída!</h2>";
        echo "<p>O projeto foi configurado com sucesso.</p>";
        echo "<p><a href='index.php' style='background: #6aabc2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir para o site</a></p>";
        echo "<p><a href='admin/' style='background: #22c55e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Painel Admin</a></p>";
        
    } catch (Exception $e) {
        echo "<h2>❌ Erro na Instalação</h2>";
        echo "<p>Erro: " . $e->getMessage() . "</p>";
        echo "<p><a href='install_infinityfree.php'>Tentar Novamente</a></p>";
    }
    exit;
}
?>

<style>
body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
.form-group { margin-bottom: 20px; }
label { display: block; margin-bottom: 5px; font-weight: bold; }
input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
button { background: #6aabc2; color: white; padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #6d28d9; }
</style>

<form method="POST">
    <h2>📋 Configuração do Projeto</h2>
    
    <div class="form-group">
        <label>Subdomínio do InfinityFree:</label>
        <input type="text" name="domain" placeholder="ex: meusite" required>
        <small>Seu site será: https://meusite.infinityfreeapp.com</small>
    </div>
    
    <h3>🗄️ Banco de Dados MySQL</h3>
    <div class="form-group">
        <label>Nome do Banco:</label>
        <input type="text" name="db_name" placeholder="ex: u123456789_sitepro" required>
    </div>
    
    <div class="form-group">
        <label>Usuário do Banco:</label>
        <input type="text" name="db_user" placeholder="ex: u123456789_admin" required>
    </div>
    
    <div class="form-group">
        <label>Senha do Banco:</label>
        <input type="password" name="db_pass" required>
    </div>
    
    <h3>💳 Mercado Pago</h3>
    <div class="form-group">
        <label>Public Key:</label>
        <input type="text" name="mp_public_key" placeholder="APP_USR-..." required>
    </div>
    
    <div class="form-group">
        <label>Access Token:</label>
        <input type="text" name="mp_access_token" placeholder="APP_USR-..." required>
    </div>
    
    <h3>📧 Email</h3>
    <div class="form-group">
        <label>Senha do Email:</label>
        <input type="password" name="email_pass" placeholder="Senha do email do InfinityFree">
        <small>Configure o email no painel do InfinityFree primeiro</small>
    </div>
    
    <button type="submit">Instalar Projeto</button>
</form>

<h3>📝 Instruções:</h3>
<ol>
    <li>Crie uma conta no <a href="https://infinityfree.net" target="_blank">InfinityFree</a></li>
    <li>Crie um banco de dados MySQL no painel</li>
    <li>Configure o email no painel</li>
    <li>Obtenha as credenciais do Mercado Pago</li>
    <li>Preencha o formulário acima</li>
</ol>
