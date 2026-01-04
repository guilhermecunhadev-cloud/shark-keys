<?php

class MercadoPagoService {
    private $publicKey;
    private $accessToken;
    private $mode;
    
    public function __construct() {
        $config = require __DIR__ . '/../../config/app.php';
        $this->publicKey = $config['mercadopago']['public_key'];
        $this->accessToken = $config['mercadopago']['access_token'];
        $this->mode = $config['mercadopago']['mode'];
    }
    
    /**
     * Criar preferência de pagamento
     */
    public function createPreference($orderData) {
        // Validar dados obrigatórios
        if (empty($orderData['price']) || !is_numeric($orderData['price'])) {
            throw new Exception('Preço inválido ou não fornecido');
        }
        
        // Garantir que o preço seja um número
        $unitPrice = (float) $orderData['price'];
        
        // Validar se o preço é válido
        if ($unitPrice <= 0) {
            throw new Exception('Preço deve ser maior que zero');
        }
        
        // Log para debug
        error_log("MercadoPago - Dados recebidos: " . json_encode($orderData));
        error_log("MercadoPago - Preço convertido: " . $unitPrice . " (tipo: " . gettype($unitPrice) . ")");
        
        $preference = [
            'items' => [
                [
                    'title' => $orderData['product_title'],
                    'quantity' => 1,
                    'unit_price' => $unitPrice,
                    'currency_id' => 'BRL'
                ]
            ],
            'payer' => [
                'name' => $orderData['customer_name'],
                'email' => $orderData['customer_email']
            ],
            'back_urls' => [
                'success' => base_url('pages/success.php'),
                'failure' => base_url('pages/failure.php'),
                'pending' => base_url('pages/pending.php')
            ],
            'auto_return' => 'approved',
            'external_reference' => $orderData['order_id'],
            'metadata' => [
                'user_id' => $orderData['user_id'],
                'product_id' => $orderData['product_id'],
                'customer_name' => $orderData['customer_name'],
                'customer_email' => $orderData['customer_email'],
                'customer_phone' => $orderData['customer_phone'],
                'price' => $unitPrice,
                'total' => $unitPrice
            ],
            'notification_url' => base_url('webhook/mercadopago.php'),
            'statement_descriptor' => 'SHARKEYS STORE'
        ];
        
        // Log da preferência completa
        error_log("MercadoPago - Preferência completa: " . json_encode($preference));
        
        return $this->makeRequest('checkout/preferences', $preference);
    }
    
    /**
     * Verificar status do pagamento
     */
    public function getPaymentStatus($paymentId) {
        return $this->makeRequest("v1/payments/{$paymentId}");
    }
    
    /**
     * Processar notificação webhook
     */
    public function processWebhook($data) {
        if (isset($data['type']) && $data['type'] === 'payment') {
            $paymentId = $data['data']['id'];
            $payment = $this->getPaymentStatus($paymentId);
            
            if ($payment && $payment['status'] === 'approved') {
                return [
                    'status' => 'approved',
                    'payment_id' => $paymentId,
                    'external_reference' => $payment['external_reference'],
                    'amount' => $payment['transaction_amount'],
                    'order_data' => $payment['metadata'] ?? []
                ];
            }
        }
        
        return null;
    }
    
    /**
     * Fazer requisição para API do Mercado Pago
     */
    private function makeRequest($endpoint, $data = null) {
        $baseUrl = $this->mode === 'production' 
            ? "https://api.mercadopago.com"
            : "https://api.mercadopago.com";
            
        $url = $baseUrl . "/" . $endpoint;
            
        $headers = [
            'Authorization: Bearer ' . $this->accessToken,
            'Content-Type: application/json',
            'X-Idempotency-Key: ' . uniqid()
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        if ($data) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            $decoded = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("MercadoPago API response JSON error: " . json_last_error_msg());
                error_log("Raw response: " . $response);
                throw new Exception("Resposta inválida da API do Mercado Pago");
            }
            return $decoded;
        }
        
        error_log("MercadoPago API error - HTTP Code: $httpCode, Response: $response");
        throw new Exception("Erro na API do Mercado Pago (HTTP $httpCode): " . $response);
    }
    
    /**
     * Obter public key para frontend
     */
    public function getPublicKey() {
        return $this->publicKey;
    }
}
