<?php /** @var array $orders */ ?>
<h2>Мої замовлення</h2>
<?php if (empty($orders)): ?>
    <p>У вас немає замовлень.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <div class="order">
            <h3>Замовлення #<?= htmlspecialchars($order['id']) ?> — <?= htmlspecialchars($order['status']) ?> — <?= htmlspecialchars($order['created_at']) ?></h3>
            <p>Сума: <?= number_format((float)$order['total'], 2, '.', ' ') ?> грн</p>
            <?php if (!empty($order['items'])): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Ціна</th>
                            <th>Кількість</th>
                            <th>Сума</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $it): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($it['product_name']) ?><?php if (!empty($it['size'])): ?> <small style="font-weight:400;color:#666">(<?= htmlspecialchars($it['size']) ?>)</small><?php endif; ?></td>
                                        <td><?= number_format((float)$it['unit_price'], 2, '.', ' ') ?> грн</td>
                                        <td><?= (int)$it['quantity'] ?></td>
                                        <td><?= number_format((float)$it['subtotal'], 2, '.', ' ') ?> грн</td>
                                    </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
