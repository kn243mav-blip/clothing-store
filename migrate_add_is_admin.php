<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();
try {
    $cols = $db->query("PRAGMA table_info('users')")->fetchAll(PDO::FETCH_ASSOC);
    $has = false;
    foreach ($cols as $c) {
        if ($c['name'] === 'is_admin') {
            $has = true;
            break;
        }
    }
    if (!$has) {
        $db->exec("ALTER TABLE users ADD COLUMN is_admin INTEGER DEFAULT 0");
        echo "Added is_admin column.\n";
    } else {
        echo "is_admin column already exists.\n";
    }
} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
}
