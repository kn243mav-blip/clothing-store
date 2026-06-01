<?php
$error = $error ?? '';
?>

<section class="section">
    <div class="container">
        <h1>Вхід в адмін-панель</h1>

        <?php if ($error !== ''): ?>
            <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=admin/login" class="form">
            <div class="form__group">
                <label for="admin_login" class="form__label">Логін адміністратора <span class="required">*</span></label>
                <input type="text" id="admin_login" name="login" class="form__input" placeholder="admin" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
            </div>

            <div class="form__group">
                <label for="admin_password" class="form__label">Пароль <span class="required">*</span></label>
                <input type="password" id="admin_password" name="password" class="form__input" placeholder="Пароль адміністратора">
            </div>

            <div class="form__actions">
                <button type="submit" class="btn">Увійти</button>
                <a href="index.php?route=index/main" class="btn btn--secondary">Назад</a>
            </div>
        </form>
    </div>
</section>
