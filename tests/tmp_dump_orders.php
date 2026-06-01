<?php
$db = new PDO('sqlite:' . __DIR__ . '/database/app.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$orders = $db->query('SELECT * FROM orders ORDER BY id')->fetchAll();
$itemStmt = $db->prepare('SELECT * FROM order_items WHERE order_id = :id');
foreach ($orders as &$o) {
    $itemStmt->execute([':id' => $o['id']]);
    $o['items'] = $itemStmt->fetchAll();
}
$users = $db->query('SELECT id, login FROM users ORDER BY id')->fetchAll();

echo json_encode(['orders' => $orders, 'users' => $users], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
