<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();
$stmt = $db->query('SELECT id,name,category,description,price,stock FROM products ORDER BY id');
$rows = $stmt->fetchAll();
foreach ($rows as $r) {
    echo $r['id'] . " | " . $r['name'] . " | " . $r['category'] . " | " . $r['description'] . " | " . $r['price'] . " | " . $r['stock'] . "\n";
}
