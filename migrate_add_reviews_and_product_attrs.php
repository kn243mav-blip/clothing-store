<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();

try {
    // Add columns if not exists (SQLite doesn't support IF NOT EXISTS for ADD COLUMN
    $cols = $db->query("PRAGMA table_info('products')")->fetchAll(PDO::FETCH_ASSOC);
    $names = array_column($cols, 'name');

    if (!in_array('sizes', $names)) {
        $db->exec("ALTER TABLE products ADD COLUMN sizes TEXT DEFAULT ''");
        echo "Added column products.sizes\n";
    } else {
        echo "products.sizes already exists\n";
    }

    if (!in_array('colors', $names)) {
        $db->exec("ALTER TABLE products ADD COLUMN colors TEXT DEFAULT ''");
        echo "Added column products.colors\n";
    } else {
        echo "products.colors already exists\n";
    }

    $db->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    user_id INTEGER,
    rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
);
SQL
    );

    echo "Reviews table ensured.\n";
} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
}
