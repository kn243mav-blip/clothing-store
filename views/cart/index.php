<?php
$items = $items ?? [];
$total = $total ?? 0;
?>

<section class="section">
    <div class="container">
        <div class="section__heading">
            <p class="eyebrow">Ваш вибір</p>
            <h1>Кошик</h1>
        </div>

        <?php if (empty($items)): ?>
            <div class="empty-state">
                <h2>Кошик порожній</h2>
                <p>Додайте пальто, сукню або аксесуар з каталогу.</p>
                <a href="index.php?route=catalog/list" class="btn">Перейти до каталогу</a>
            </div>
        <?php else: ?>
            <form method="POST" action="index.php?route=cart/update" class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($items as $item): ?>
                        <?php $product = $item['product']; $size = $item['size'] ?? ''; ?>
                        <article class="cart-item">
                            <div>
                                <span class="cart-item__category"><?= htmlspecialchars($product['category']) ?></span>
                                <h2><?= htmlspecialchars($product['name']) ?><?php if ($size !== ''): ?> <small style="font-weight:400;color:#666">(<?= htmlspecialchars($size) ?>)</small><?php endif; ?></h2>
                                <p><?= number_format((float)$product['price'], 0, '.', ' ') ?> грн за одиницю</p>
                            </div>
                            <label>
                                Кількість
                                <input class="form__input cart-item__qty" type="number" min="0"
                                       name="quantity[<?= (int)$product['id'] ?>][<?= htmlspecialchars($size, ENT_QUOTES) ?>]"
                                       value="<?= (int)$item['quantity'] ?>">
                            </label>
                            <strong><?= number_format((float)$item['subtotal'], 0, '.', ' ') ?> грн</strong>
                            <a class="btn btn--small btn--danger" href="index.php?route=cart/remove&id=<?= (int)$product['id'] ?>&size=<?= rawurlencode($size) ?>">Прибрати</a>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="cart-summary">
                    <h2>Разом</h2>
                    <div class="cart-summary__row">
                        <span>Товари</span>
                        <strong><?= number_format((float)$total, 0, '.', ' ') ?> грн</strong>
                    </div>
                    <div class="cart-summary__row">
                        <span>Доставка</span>
                        <strong>безкоштовно</strong>
                    </div>
                    <div class="cart-summary__total">
                        <span>До сплати</span>
                        <strong><?= number_format((float)$total, 0, '.', ' ') ?> грн</strong>
                    </div>
                    <button type="submit" class="btn">Оновити кошик</button>
                    <button type="submit" class="btn btn--primary" formaction="index.php?route=cart/checkout">Оформити замовлення</button>
                    <a href="index.php?route=cart/clear" class="btn btn--secondary">Очистити</a>
                </aside>
            </form>
        <?php endif; ?>
    </div>
</section>
