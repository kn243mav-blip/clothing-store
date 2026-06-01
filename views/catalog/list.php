<?php
$products = $products ?? [];
$categories = $categories ?? [];
$currentCategory = $currentCategory ?? '';
$q = $q ?? '';
$cartSession = $_SESSION['cart'] ?? [];
$fallbackImages = [
    'Жінкам' => 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=700&q=80',
    'Чоловікам' => 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=700&q=80',
    'Аксесуари' => 'https://images.unsplash.com/photo-1506629905607-d9f297d2f90d?auto=format&fit=crop&w=700&q=80',
    'Sale' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=700&q=80',
];
?>

<section class="catalog-hero">
    <div class="container">
        <p class="eyebrow">Каталог</p>
        <h1>Одяг та аксесуари</h1>
        <p>Оберіть категорію, перегляньте інформацію про товар і додайте потрібні позиції у кошик.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="catalog-filters">
            <form method="GET" action="index.php" class="search-form" style="display:flex;gap:8px;align-items:center;margin-bottom:12px;">
                <input type="hidden" name="route" value="catalog/list">
                <input type="text" name="q" class="form__input" placeholder="Пошук товарів..." value="<?= htmlspecialchars($q) ?>">
                <?php if ($currentCategory !== ''): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($currentCategory) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn--small">Пошук</button>
            </form>
        </div>

        <div class="tabs">
            <a class="tab<?= $currentCategory === '' ? ' tab--active' : '' ?>" href="index.php?route=catalog/list">Усе</a>
            <?php foreach ($categories as $category): ?>
                <a class="tab<?= $currentCategory === $category ? ' tab--active' : '' ?>"
                   href="index.php?route=catalog/list&category=<?= urlencode($category) ?>">
                    <?= htmlspecialchars($category) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($q !== ''): ?>
            <div style="margin:12px 0;">Результати пошуку за запитом: <strong><?= htmlspecialchars($q) ?></strong></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['is_admin'])): ?>
            <div class="toolbar">
                <a href="index.php?route=catalog/create" class="btn btn--small">Додати товар</a>
            </div>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <p class="text-muted">У цій категорії поки немає товарів.</p>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): ?>
                    <?php $image = $p['image_url'] ?? ($fallbackImages[$p['category']] ?? reset($fallbackImages)); ?>
                    <article class="product-card">
                        <a href="index.php?route=catalog/view&id=<?= (int)$p['id'] ?>">
                            <img class="product-card__image" src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        </a>
                        <div class="product-card__body">
                            <div class="product-card__meta">
                                <span><?= htmlspecialchars($p['category']) ?></span>
                                <strong><?= number_format((float)$p['price'], 0, '.', ' ') ?> грн</strong>
                            </div>
                            <h2><a href="index.php?route=catalog/view&id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h2>
                            <p><?= htmlspecialchars($p['description']) ?></p>
                            <?php $stock = (int)($p['stock'] ?? 0); ?>
                            <div class="product-card__details">
                                <span>Розміри: <?= htmlspecialchars($p['sizes'] ?: 'XS-XL') ?></span>
                                <span><?= $stock > 0 ? 'В наявності: ' . $stock . ' шт' : 'Немає в наявності' ?></span>
                            </div>
                            <div class="product-card__actions">
                                <?php $sizesList = array_filter(array_map('trim', explode(',', $p['sizes'] ?? ''))); ?>
                                <?php $inCart = 0; if (isset($cartSession[$p['id']])) { $c = $cartSession[$p['id']]; $inCart = is_array($c) ? array_sum($c) : (int)$c; } ?>
                                <?php if (!empty($sizesList)): ?>
                                    <a href="index.php?route=catalog/view&id=<?= (int)$p['id'] ?>" class="btn btn--small">Оберіть розмір</a>
                                <?php else: ?>
                                    <form method="POST" action="index.php?route=cart/add">
                                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                        <button type="submit" class="btn btn--small" <?= $stock <= 0 || $inCart >= $stock ? 'disabled' : '' ?>>
                                            <?= $inCart >= $stock ? 'Достатньо в кошику' : 'У кошик' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <?php if (!empty($_SESSION['is_admin'])): ?>
                                    <a href="index.php?route=catalog/edit&id=<?= (int)$p['id'] ?>" class="btn btn--small btn--secondary">Редагувати</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
