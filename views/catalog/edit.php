<?php
$errors = $errors ?? [];
$product = $product ?? [];
?>

<section class="section">
    <div class="container">
        <h1>Редагувати товар</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <strong>Перевірте поля:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=catalog/edit&id=<?= (int)$product['id'] ?>" class="form" enctype="multipart/form-data">
            <div class="form__group">
                <label for="prod_name" class="form__label">Назва <span class="required">*</span></label>
                <input type="text" id="prod_name" name="name" class="form__input"
                       value="<?= htmlspecialchars($product['name'] ?? '') ?>">
            </div>

            <div class="form__row">
                <div class="form__group">
                    <label for="prod_price" class="form__label">Ціна, грн <span class="required">*</span></label>
                    <input type="number" id="prod_price" name="price" class="form__input" step="0.01" min="0"
                           value="<?= htmlspecialchars($product['price'] ?? '') ?>">
                </div>

                <div class="form__group">
                    <label for="prod_stock" class="form__label">Наявність, шт <span class="required">*</span></label>
                    <input type="number" id="prod_stock" name="stock" class="form__input" step="1" min="0"
                           value="<?= htmlspecialchars($product['stock'] ?? '0') ?>">
                </div>
            </div>

            <div class="form__group">
                <label for="prod_category" class="form__label">Категорія</label>
                <select id="prod_category" name="category" class="form__select">
                    <?php foreach (['Жінкам', 'Чоловікам', 'Аксесуари', 'Sale'] as $category): ?>
                        <option value="<?= $category ?>" <?= ($product['category'] ?? '') === $category ? 'selected' : '' ?>>
                            <?= $category ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form__group">
                <label for="prod_desc" class="form__label">Опис</label>
                <textarea id="prod_desc" name="description" class="form__textarea"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <div class="form__group">
                <label for="prod_sizes" class="form__label">Розміри (через кому)</label>
                <input type="text" id="prod_sizes" name="sizes" class="form__input"
                       value="<?= htmlspecialchars($product['sizes'] ?? '') ?>" placeholder="S,M,L,XL">
            </div>

            

            <div class="form__group">
                <label class="form__label">Поточне фото</label>
                <?php if (!empty($product['image_url'])): ?>
                    <div style="margin-bottom:8px;">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width:200px;display:block;border:1px solid #eee;padding:4px;">
                    </div>
                    <label><input type="checkbox" name="remove_image" value="1"> Видалити поточне фото</label>
                <?php else: ?>
                    <p class="text-muted">Фото не встановлено.</p>
                <?php endif; ?>
            </div>

            <div class="form__group">
                <label for="prod_image" class="form__label">Завантажити нове фото</label>
                <input type="file" id="prod_image" name="image" accept="image/*" class="form__input">
                <p class="text-muted">Максимальний розмір 5MB. Доступні формати: JPG, PNG, GIF, WEBP.</p>
            </div>

            <div class="form__actions">
                <button type="submit" class="btn">Оновити</button>
                <a href="index.php?route=catalog/list" class="btn btn--secondary">Назад</a>
            </div>
        </form>
    </div>
</section>
