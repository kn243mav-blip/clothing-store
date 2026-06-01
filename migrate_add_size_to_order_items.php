<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();

try {
    $cols = $db->query("PRAGMA table_info('order_items')")->fetchAll(PDO::FETCH_ASSOC);
    $names = array_column($cols, 'name');

    if (!in_array('size', $names)) {
        $db->exec("ALTER TABLE order_items ADD COLUMN size TEXT DEFAULT ''");
        echo "Added column order_items.size\n";
    } else {
        echo "order_items.size already exists\n";
    }
} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
}
