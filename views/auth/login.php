<?php
$error = $error ?? '';
?>

<section class="section">
    <div class="container">
        <h1>Вхід</h1>

        <?php if ($error !== ''): ?>
            <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=auth/login" class="form">
            <div class="form__group">
                <label for="login" class="form__label">Логін <span class="required">*</span></label>
                <input type="text" id="login" name="login" class="form__input"
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                       placeholder="Ваш логін">
            </div>

            <div class="form__group">
                <label for="password" class="form__label">Пароль <span class="required">*</span></label>
                <input type="password" id="password" name="password" class="form__input"
                       placeholder="Ваш пароль">
            </div>

            <div class="form__actions">
                <button type="submit" class="btn">Увійти</button>
                <a href="index.php?route=auth/register" class="btn btn--secondary">Зареєструватися</a>
            </div>
        </form>
    </div>
</section>
