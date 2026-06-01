<?php
$message = $message ?? '';
$error = $error ?? '';
$currentName = $currentName ?? '';
$currentGender = $currentGender ?? '';
?>

<section class="section">
    <div class="container">
        <h1>Привітання</h1>
        <p>Введіть ваше імʼя. Дані зберігаються у cookie на 30 днів та відображаються у шапці сайту.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="alert alert--success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($currentName !== ''): ?>
            <div class="alert alert--info">
                Поточне привітання:
                <strong>Вітаємо вас, <?= $currentGender === 'female' ? 'пані' : 'пане' ?> <?= htmlspecialchars($currentName) ?>!</strong>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=settings/greeting" class="form">
            <div class="form__group">
                <label for="greeting_name" class="form__label">Ваше імʼя <span class="required">*</span></label>
                <input type="text" id="greeting_name" name="greeting_name" class="form__input"
                       value="<?= htmlspecialchars($currentName) ?>" placeholder="Введіть ваше імʼя">
            </div>

            <fieldset class="form__group form__fieldset">
                <legend class="form__label">Звертання <span class="required">*</span></legend>
                <div class="form__radio-group">
                    <label class="form__radio">
                        <input type="radio" name="greeting_gender" value="male"
                            <?= $currentGender === 'male' || $currentGender === '' ? 'checked' : '' ?>>
                        <span>Пане</span>
                    </label>
                    <label class="form__radio">
                        <input type="radio" name="greeting_gender" value="female"
                            <?= $currentGender === 'female' ? 'checked' : '' ?>>
                        <span>Пані</span>
                    </label>
                </div>
            </fieldset>

            <div class="form__actions">
                <button type="submit" class="btn">Зберегти в Cookie</button>
            </div>
        </form>

        <p class="text-muted text-muted--mt">Також доступна <a href="index.php?route=settings/color">зміна кольору фону</a>.</p>
    </div>
</section>
