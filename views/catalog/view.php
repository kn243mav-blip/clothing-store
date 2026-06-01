<?php
$product = $product ?? [];
$avg = $avg ?? ['avg_rating' => null, 'reviews_count' => 0];
$reviews = $reviews ?? [];
$cart = $_SESSION['cart'] ?? [];
$inCart = 0;
if (!empty($cart[$product['id']]) && is_array($cart[$product['id']])) {
    $inCart = array_sum($cart[$product['id']]);
}
$fallbackImage = 'https://images.unsplash.com/photo-1520975681912-6b8fb87c1e8b?auto=format&fit=crop&w=900&q=80';
$image = $product['image_url'] ?: $fallbackImage;
$sizes = array_filter(array_map('trim', explode(',', $product['sizes'] ?? '')));
$avgRating = $avg['avg_rating'] ? round((float)$avg['avg_rating'], 1) : null;
?>

<section class="section">
    <div class="container">
        <div class="product-detail">
            <div class="product-detail__media">
                <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width:100%;border:1px solid #eee;padding:8px;">
            </div>
            <div class="product-detail__info">
                <h1><?= htmlspecialchars($product['name'] ?? '') ?></h1>
                <p class="muted">Категорія: <?= htmlspecialchars($product['category'] ?? '-') ?></p>
                <p class="price"><strong><?= number_format((float)$product['price'], 0, '.', ' ') ?> грн</strong></p>
                <p><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

                <p><strong>Розміри:</strong> <?= $sizes ? implode(', ', array_map('htmlspecialchars', $sizes)) : 'S, M, L, XL' ?></p>
                

                <p><strong>Наявність:</strong> <?= (int)($product['stock'] ?? 0) ?> шт</p>

                <div style="margin:12px 0;">
                    <form method="POST" action="index.php?route=cart/add">
                        <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                        <?php if (!empty($sizes)): ?>
                            <div class="form__group">
                                <?php foreach ($sizes as $i => $s): ?>
                                    <label style="margin-right:8px;">
                                        <input type="radio" name="size" value="<?= htmlspecialchars($s) ?>" <?= $i === 0 ? 'checked' : '' ?>> <?= htmlspecialchars($s) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="size" value="">
                        <?php endif; ?>

                        <button type="submit" class="btn" <?= ((int)($product['stock'] ?? 0) <= 0 || $inCart >= (int)($product['stock'] ?? 0)) ? 'disabled' : '' ?>>
                            <?= $inCart >= (int)($product['stock'] ?? 0) ? 'Достатньо в кошику' : 'У кошик' ?>
                        </button>
                    </form>
                </div>

                <div class="product-rating">
                    <strong>Оцінка:</strong>
                    <?php if ($avgRating !== null): ?>
                        <span><?= $avgRating ?> / 5</span>
                        <span class="muted">(<?= (int)$avg['reviews_count'] ?> відгуків)</span>
                    <?php else: ?>
                        <span class="muted">Поки що немає оцінок</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <hr>

        <section>
            <h2>Відгуки</h2>
            <?php if (empty($reviews)): ?>
                <p class="text-muted">Поки що немає відгуків.</p>
            <?php else: ?>
                <?php foreach ($reviews as $r): ?>
                    <div class="review" style="border:1px solid #eee;padding:8px;margin-bottom:8px;border-radius:4px;">
                        <div style="font-weight:600;"><?= htmlspecialchars($r['user_login'] ?? 'Гість') ?> <span style="font-weight:400;color:#777">— <?= htmlspecialchars($r['created_at']) ?></span></div>
                        <div>Оцінка: <?= (int)$r['rating'] ?> / 5</div>
                        <div style="margin-top:6px;"><?= nl2br(htmlspecialchars($r['comment'] ?? '')) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <h3>Залишити відгук</h3>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <p>Щоб залишити відгук, будь ласка, <a href="index.php?route=auth/login">увійдіть</a>.</p>
            <?php else: ?>
                <form method="POST" action="index.php?route=catalog/review">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <div class="form__group">
                        <label for="rating">Оцінка</label>
                        <select id="rating" name="rating" class="form__select">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form__group">
                        <label for="comment">Відгук</label>
                        <textarea id="comment" name="comment" class="form__textarea" rows="4"></textarea>
                    </div>
                    <div class="form__actions">
                        <button type="submit" class="btn">Відправити</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </div>
</section>
