<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();
$stmt = $db->query('SELECT id, login, email, is_admin FROM users ORDER BY id');
foreach ($stmt->fetchAll() as $u) {
    echo $u['id'] . " | " . $u['login'] . " | " . $u['email'] . " | is_admin=" . ($u['is_admin'] ?? 0) . "\n";
}
