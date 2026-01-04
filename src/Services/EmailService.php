<?php
require_once __DIR__ . '/../../config/email.php';

class EmailService {
    private $config;
    
    public function __construct() {
        $this->config = require __DIR__ . '/../../config/email.php';
    }
    
    public function sendKeyEmail($customerEmail, $customerName, $productName, $key, $orderId) {
        $subject = "Sua Key Steam - $productName - Pedido #$orderId";
        
        $html = $this->getKeyEmailTemplate($customerName, $productName, $key, $orderId);
        
        return $this->sendEmail($customerEmail, $subject, $html);
    }
    
    public function sendAccountEmail($customerEmail, $customerName, $productName, $accountData, $orderId) {
        $subject = "Sua Conta Steam - $productName - Pedido #$orderId";
        
        $html = $this->getAccountEmailTemplate($customerName, $productName, $accountData, $orderId);
        
        return $this->sendEmail($customerEmail, $subject, $html);
    }
    
    private function getKeyEmailTemplate($customerName, $productName, $key, $orderId) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Key Steam - $productName</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #6aabc2, #8bc5d4); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .key-box { background: #f8f9fa; border: 2px dashed #6aabc2; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center; }
                .key-code { font-family: 'Courier New', monospace; font-size: 18px; font-weight: bold; color: #6aabc2; background: white; padding: 10px; border-radius: 6px; letter-spacing: 2px; }
                .instructions { background: #e3f2fd; border-left: 4px solid #2196f3; padding: 15px; margin: 20px 0; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
                .btn { display: inline-block; background: #6aabc2; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Sua Key Steam Chegou!</h1>
                    <p>Olá $customerName, sua compra foi processada com sucesso!</p>
                </div>
                
                <div class='content'>
                    <h2>Detalhes do Pedido</h2>
                    <p><strong>Produto:</strong> $productName</p>
                    <p><strong>Pedido:</strong> #$orderId</p>
                    <p><strong>Data:</strong> " . date('d/m/Y H:i') . "</p>
                    
                    <div class='key-box'>
                        <h3>🔑 Sua Key Steam</h3>
                        <div class='key-code'>$key</div>
                        <p><small>Copie a key acima e cole no Steam</small></p>
                    </div>
                    
                    <div class='instructions'>
                        <h3>Como Ativar no Steam:</h3>
                        <ol>
                            <li>Abra o Steam no seu computador</li>
                            <li>Clique em <strong>Jogos</strong> → <strong>Ativar um Produto no Steam</strong></li>
                            <li>Cole a key acima no campo indicado</li>
                            <li>Clique em <strong>Avançar</strong> e siga as instruções</li>
                        </ol>
                    </div>
                    
                    <div style='background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin: 20px 0;'>
                        <h4>Importante:</h4>
                        <ul>
                            <li>Esta key é válida apenas para a região Brasil/Sudeste Asiático</li>
                            <li>Use a key o mais rápido possível</li>
                            <li>Em caso de problemas, entre em contato no Discord</li>
                        </ul>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Obrigado por comprar na <strong>Sharkeys</strong>!</p>
                    <p>Precisa de ajuda? <a href='https://discord.gg/BmeJHNHzHr' style='color: #6aabc2;'>Entre no nosso Discord</a></p>
                    <p><small>Este é um email automático, não responda.</small></p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getAccountEmailTemplate($customerName, $productName, $accountData, $orderId) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Conta Steam - $productName</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #6aabc2, #8bc5d4); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .account-box { background: #f8f9fa; border: 2px solid #6aabc2; border-radius: 8px; padding: 20px; margin: 20px 0; }
                .account-info { background: white; padding: 15px; border-radius: 6px; margin: 10px 0; }
                .instructions { background: #e3f2fd; border-left: 4px solid #2196f3; padding: 15px; margin: 20px 0; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Sua Conta Steam Chegou!</h1>
                    <p>Olá $customerName, sua compra foi processada com sucesso!</p>
                </div>
                
                <div class='content'>
                    <h2>Detalhes do Pedido</h2>
                    <p><strong>Produto:</strong> $productName</p>
                    <p><strong>Pedido:</strong> #$orderId</p>
                    <p><strong>Data:</strong> " . date('d/m/Y H:i') . "</p>
                    
                    <div class='account-box'>
                        <h3>🔑 Dados da Conta Steam</h3>
                        <div class='account-info'>
                            <p><strong>Email:</strong> " . $accountData['email'] . "</p>
                            <p><strong>Senha:</strong> " . $accountData['password'] . "</p>
                            <p><strong>Steam Guard:</strong> " . $accountData['steam_guard'] . "</p>
                        </div>
                    </div>
                    
                    <div class='instructions'>
                        <h3>Como Acessar a Conta:</h3>
                        <ol>
                            <li>Abra o Steam no seu computador</li>
                            <li>Clique em <strong>Entrar</strong></li>
                            <li>Use o email e senha fornecidos acima</li>
                            <li>Se solicitado, use o código Steam Guard</li>
                        </ol>
                    </div>
                    
                    <div class='warning'>
                        <h4>Importante:</h4>
                        <ul>
                            <li>Altere a senha imediatamente após o primeiro acesso</li>
                            <li>Configure seu próprio Steam Guard</li>
                            <li>Esta conta é sua agora, use com responsabilidade</li>
                            <li>Em caso de problemas, entre em contato no Discord</li>
                        </ul>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Obrigado por comprar na <strong>Sharkeys</strong>!</p>
                    <p>Precisa de ajuda? <a href='https://discord.gg/BmeJHNHzHr' style='color: #6aabc2;'>Entre no nosso Discord</a></p>
                    <p><small>Este é um email automático, não responda.</small></p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function sendEmail($to, $subject, $html) {
        // Usando mail() nativo do PHP (mais simples)
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $this->config['from_name'] . ' <' . $this->config['from_email'] . '>',
            'Reply-To: ' . $this->config['reply_to'],
            'X-Mailer: PHP/' . phpversion()
        ];
        
        $headersString = implode("\r\n", $headers);
        
        return mail($to, $subject, $html, $headersString);
    }
    
    // Método alternativo usando PHPMailer (mais robusto)
    public function sendEmailWithPHPMailer($to, $subject, $html) {
        // Para usar PHPMailer, instale via Composer:
        // composer require phpmailer/phpmailer
        
        /*
        require_once __DIR__ . '/../../vendor/autoload.php';
        
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\SMTP;
        use PHPMailer\PHPMailer\Exception;
        
        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $this->config['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->config['smtp_username'];
            $mail->Password = $this->config['smtp_password'];
            $mail->SMTPSecure = $this->config['smtp_encryption'];
            $mail->Port = $this->config['smtp_port'];
            
            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($to);
            $mail->addReplyTo($this->config['reply_to']);
            
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $mail->ErrorInfo);
            return false;
        }
        */
    }
}
?>
