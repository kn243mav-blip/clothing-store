<?php
$db = new PDO('sqlite:' . __DIR__ . '/database/app.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$db->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (:pid, :uid, :rating, :comment)')
   ->execute([':pid' => 1, ':uid' => 1, ':rating' => 5, ':comment' => 'Тестовий відгук']);

$rows = $db->query('SELECT r.*, u.login as user_login FROM reviews r LEFT JOIN users u ON u.id = r.user_id WHERE product_id = 1 ORDER BY created_at DESC')->fetchAll();
echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
