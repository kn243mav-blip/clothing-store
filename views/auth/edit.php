<?php
$user = $user ?? [];
$errors = $errors ?? [];
?>

<section class="section">
    <div class="container">
        <h1>Редагувати профіль</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <strong>Виправте помилки:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=auth/edit" class="form">
            <div class="form__group">
                <label for="edit_login" class="form__label">Логін</label>
                <input type="text" id="edit_login" class="form__input" value="<?= htmlspecialchars($user['login'] ?? '') ?>" disabled>
                <span class="form__hint">Логін змінити не можна</span>
            </div>

            <div class="form__group">
                <label for="edit_email" class="form__label">E-mail <span class="required">*</span></label>
                <input type="email" id="edit_email" name="email" class="form__input"
                       value="<?= htmlspecialchars($user['email'] ?? '') ?>">
            </div>

            <div class="form__row">
                <div class="form__group">
                    <label for="edit_first_name" class="form__label">Імʼя <span class="required">*</span></label>
                    <input type="text" id="edit_first_name" name="first_name" class="form__input"
                           value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                </div>

                <div class="form__group">
                    <label for="edit_last_name" class="form__label">Прізвище <span class="required">*</span></label>
                    <input type="text" id="edit_last_name" name="last_name" class="form__input"
                           value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                </div>
            </div>

            <div class="form__row">
                <div class="form__group">
                    <label for="edit_phone" class="form__label">Телефон</label>
                    <input type="tel" id="edit_phone" name="phone" class="form__input"
                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>

                <div class="form__group">
                    <label for="edit_city" class="form__label">Місто</label>
                    <input type="text" id="edit_city" name="city" class="form__input"
                           value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                </div>
            </div>

            <div class="form__group">
                <label for="edit_about" class="form__label">Про себе</label>
                <textarea id="edit_about" name="about" class="form__textarea"><?= htmlspecialchars($user['about'] ?? '') ?></textarea>
            </div>

            <div class="form__actions">
                <button type="submit" class="btn">Зберегти</button>
                <a href="index.php?route=auth/profile" class="btn btn--secondary">Скасувати</a>
            </div>
        </form>
    </div>
</section>
