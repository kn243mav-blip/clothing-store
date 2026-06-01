<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();

$items = [
    [
        'name' => 'Светр бавовняний',
        'price' => 1399.00,
        'category' => 'Жінкам',
        'description' => 'Мʼякий светр з бавовни на щодень. Підходить для прохолодної погоди.',
        'image_url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=700&q=80',
        'stock' => 10,
    ],
    [
        'name' => 'Куртка весняна',
        'price' => 2799.00,
        'category' => 'Чоловікам',
        'description' => 'Легка куртка для міжсезоння з водовідштовхувальним покриттям.',
        'image_url' => 'https://images.unsplash.com/photo-1520975911203-9e5b7b65f5b8?auto=format&fit=crop&w=700&q=80',
        'stock' => 5,
    ],
];

$stmt = $db->prepare('INSERT INTO products (name, price, category, description, image_url, stock) VALUES (:name, :price, :category, :description, :image_url, :stock)');
foreach ($items as $it) {
    $stmt->execute([
        ':name' => $it['name'],
        ':price' => $it['price'],
        ':category' => $it['category'],
        ':description' => $it['description'],
        ':image_url' => $it['image_url'],
        ':stock' => $it['stock'],
    ]);
}

echo "Inserted " . count($items) . " products\n";
