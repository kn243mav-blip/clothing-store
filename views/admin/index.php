<?php
$products = $products ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
$categories = $categories ?? ['Жінкам', 'Чоловікам', 'Аксесуари', 'Sale'];
?>

<section class="section">
    <div class="container">
        <div class="section__heading">
            <p class="eyebrow">Керування магазином</p>
            <h1>Адмін-панель</h1>
            <p>Додайте новий товар у каталог і вкажіть кількість одиниць у наявності.</p>
        </div>

        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
            <div style="text-align:right;margin-bottom:12px;">
                <a href="index.php?route=admin/orders" class="btn btn--small">Переглянути замовлення</a>
                <a href="index.php?route=admin/logout" class="btn btn--small btn--secondary">Вийти з адмінки</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <strong>Перевірте дані:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="admin-layout">
            <form method="POST" action="index.php?route=admin/index" class="form admin-panel">
                <h2>Новий товар</h2>

                <div class="form__group">
                    <label for="admin_name" class="form__label">Назва <span class="required">*</span></label>
                    <input id="admin_name" name="name" class="form__input" type="text"
                           value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                           placeholder="Наприклад: Жакет Ruby">
                </div>

                <div class="form__row">
                    <div class="form__group">
                        <label for="admin_price" class="form__label">Ціна, грн <span class="required">*</span></label>
                        <input id="admin_price" name="price" class="form__input" type="number" min="0" step="0.01"
                               value="<?= htmlspecialchars($old['price'] ?? '') ?>">
                    </div>
                    <div class="form__group">
                        <label for="admin_stock" class="form__label">Наявність, шт <span class="required">*</span></label>
                        <input id="admin_stock" name="stock" class="form__input" type="number" min="0" step="1"
                               value="<?= htmlspecialchars($old['stock'] ?? '1') ?>">
                    </div>
                </div>

                <div class="form__group">
                    <label for="admin_category" class="form__label">Категорія <span class="required">*</span></label>
                    <select id="admin_category" name="category" class="form__select">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category ?>" <?= ($old['category'] ?? '') === $category ? 'selected' : '' ?>>
                                <?= $category ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form__group">
                    <label for="admin_image" class="form__label">URL фото</label>
                    <input id="admin_image" name="image_url" class="form__input" type="url"
                           value="<?= htmlspecialchars($old['image_url'] ?? '') ?>"
                           placeholder="https://...">
                </div>

                <div class="form__group">
                    <label for="admin_sizes" class="form__label">Розміри (через кому)</label>
                    <input id="admin_sizes" name="sizes" class="form__input" type="text" value="<?= htmlspecialchars($old['sizes'] ?? '') ?>" placeholder="S,M,L,XL">
                </div>

                

                <div class="form__group">
                    <label for="admin_description" class="form__label">Опис</label>
                    <textarea id="admin_description" name="description" class="form__textarea"
                              placeholder="Матеріал, крій, сезон, особливості"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn">Додати товар</button>
            </form>

            <div class="admin-panel">
                <h2>Товари в базі</h2>
                <div class="admin-table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Назва</th>
                                <th>Категорія</th>
                                <th>Ціна</th>
                                <th>Наявність</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= (int)$product['id'] ?></td>
                                    <td><?= htmlspecialchars($product['name']) ?></td>
                                    <td><?= htmlspecialchars($product['category']) ?></td>
                                    <td><?= number_format((float)$product['price'], 0, '.', ' ') ?> грн</td>
                                    <td><?= (int)($product['stock'] ?? 0) ?> шт</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
