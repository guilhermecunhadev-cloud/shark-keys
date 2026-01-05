<?php
/**
 * Redirecionar para o checkout real do Mercado Pago
 */
require_once __DIR__ . '/includes/header.php';

if (!current_user()) { 
    header('Location: ' . base_url('auth/login.php')); 
    exit; 
}

$pid = (int)($_POST['product_id'] ?? 0);

if (!$pid) {
    header('Location: ' . base_url('pages/products.php'));
    exit;
}

// Redirecionar para o checkout real
header('Location: ' . base_url('pages/checkout.php?id=' . $pid));
exit;