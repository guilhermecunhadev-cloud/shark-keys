<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session.php';

$pdo = db();

$sql = [];
$sql[] = "CREATE TABLE IF NOT EXISTS users (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  name VARCHAR(120) NOT NULL,\n  email VARCHAR(160) NOT NULL UNIQUE,\n  password VARCHAR(255) NOT NULL,\n  is_admin TINYINT(1) NOT NULL DEFAULT 0,\n  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$sql[] = "CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  price DECIMAL(10,2) NOT NULL,
  promo_percent INT DEFAULT 0,
  category ENUM('CONTA', 'KEY_COM_DLC', 'KEY_SEM_DLC') NOT NULL DEFAULT 'KEY_SEM_DLC',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$sql[] = "CREATE TABLE IF NOT EXISTS product_keys (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  product_id INT NOT NULL,\n  cd_key VARCHAR(255) NOT NULL,\n  allocated TINYINT(1) NOT NULL DEFAULT 0,\n  allocated_at TIMESTAMP NULL,\n  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$sql[] = "CREATE TABLE IF NOT EXISTS orders (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  user_id INT NOT NULL,\n  total DECIMAL(10,2) NOT NULL,\n  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$sql[] = "CREATE TABLE IF NOT EXISTS order_items (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  order_id INT NOT NULL,\n  product_id INT NOT NULL,\n  price DECIMAL(10,2) NOT NULL,\n  key_id INT NULL,\n  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,\n  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,\n  FOREIGN KEY (key_id) REFERENCES product_keys(id) ON DELETE SET NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    foreach ($sql as $query) { $pdo->exec($query); }

    // Seed admin
    $cfg = load_config()['app'];
    $adminEmail = $cfg['admin_default_email'];
    $exists = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
    $exists->execute([$adminEmail]);
    if (!$exists->fetch()) {
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password,is_admin) VALUES (?,?,?,1)');
        $stmt->execute([
            'Administrador',
            $adminEmail,
            password_hash($cfg['admin_default_password'], PASSWORD_DEFAULT)
        ]);
    }

    echo 'Migração concluída. Usuário admin pronto.';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Erro ao migrar: ' . $e->getMessage();
}

