<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

try {
    $stmt = db()->query("
        SELECT 
            p.*,
            p.price * (1 - p.promo_percent/100) as final_price,
            (SELECT COUNT(*) FROM product_keys k WHERE k.product_id=p.id AND k.allocated=0) as stock
        FROM products p 
        WHERE p.active = 1 
        ORDER BY p.id DESC
    ");
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Converter tipos de dados para JSON
    foreach ($products as &$product) {
        $product['id'] = (int)$product['id'];
        $product['price'] = (float)$product['price'];
        $product['final_price'] = (float)$product['final_price'];
        $product['promo_percent'] = (int)$product['promo_percent'];
        $product['active'] = (int)$product['active'];
        $product['stock'] = (int)$product['stock'];
    }
    
    echo json_encode([
        'success' => true,
        'products' => $products
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro ao carregar produtos: ' . $e->getMessage()
    ]);
}
?>
