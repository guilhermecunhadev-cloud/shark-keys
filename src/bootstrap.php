<?php
/**
 * Bootstrap file para inicializar o sistema
 */

// Incluir configurações
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

// Inicializar sessão se não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Função para carregar classes automaticamente
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Configurar timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurar error reporting baseado no modo debug
$config = load_config();
if ($config['app']['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
