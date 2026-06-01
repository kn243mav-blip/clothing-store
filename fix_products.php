<?php
require_once __DIR__ . '/config/init.php';
require_once CLASSES_DIR . '/Database.php';
$db = Database::getInstance();
$products = [
    [1, 'Бордове вовняне пальто', 4890.00, 'Жінкам', "Довге пальто з поясом, мʼякою підкладкою та глибокими кишенями.", 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=700&q=80', 12],
    [2, 'Сукня міді Wine Night', 2790.00, 'Жінкам', 'Легка сукня міді з акцентом на талії, пасує для вечора і офісу.', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=700&q=80', 9],
    [3, 'Сорочка Ruby Classic', 1690.00, 'Жінкам', 'Базова сорочка з щільної віскози у темно-червоному відтінку.', 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=700&q=80', 18],
    [4, 'Чоловіче пальто Merlot', 5290.00, 'Чоловікам', 'Структуроване пальто прямого крою з вовняною фактурою.', 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=700&q=80', 7],
    [5, 'Худі Deep Red', 1890.00, 'Чоловікам', 'Тепле худі з начосом, манжетами та мінімалістичним логотипом.', 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=700&q=80', 20],
    [6, 'Штани Urban Bordeaux', 2290.00, 'Чоловікам', 'Вільні штани з еластичним поясом для щоденних образів.', 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=700&q=80', 11],
    [7, 'Шарф Cherry Wool', 890.00, 'Аксесуари', "Теплий вовняний шарф з мʼяким плетінням та довгою бахромою.", 'https://images.unsplash.com/photo-1520903920243-00d872a2d1c9?auto=format&fit=crop&w=700&q=80', 25],
    [8, 'Сумка Mini Bordeaux', 1490.00, 'Аксесуари', 'Компактна сумка через плече з регульованим ремінцем.', 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=700&q=80', 14],
    [9, 'Ремінь Classic Wine', 690.00, 'Аксесуари', 'Шкіряний ремінь з металевою пряжкою у срібному тоні.', 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?auto=format&fit=crop&w=700&q=80', 30],
    [10, 'Комплект Last Call', 1990.00, 'Sale', 'Фінальна ціна на капсульний комплект: сорочка плюс шарф.', 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=700&q=80', 5],
];

$stmt = $db->prepare('UPDATE products SET name = :name, price = :price, category = :category, description = :description, image_url = :image_url, stock = :stock WHERE id = :id');
foreach ($products as $p) {
    [$id, $name, $price, $category, $description, $image_url, $stock] = $p;
    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':price' => $price,
        ':category' => $category,
        ':description' => $description,
        ':image_url' => $image_url,
        ':stock' => $stock,
    ]);
}

echo "Products updated\n";
