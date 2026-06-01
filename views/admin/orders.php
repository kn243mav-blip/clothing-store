<?php /** @var array $orders */ ?>
<h2>Усі замовлення</h2>
<?php if (empty($orders)): ?>
    <p>Немає замовлень.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Користувач</th>
                <th>Сума</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Деталі</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['user_login'] ?? 'Гість') ?></td>
                    <td><?= number_format((float)$order['total'], 2, '.', ' ') ?> грн</td>
                    <td><?= htmlspecialchars($order['status']) ?></td>
                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                    <td>
                        <?php if (!empty($order['items'])): ?>
                            <ul>
                                <?php foreach ($order['items'] as $it): ?>
                                    <li>
                                        <?= htmlspecialchars($it['product_name']) ?>
                                        <?php if (!empty($it['size'])): ?> — <em><?= htmlspecialchars($it['size']) ?></em><?php endif; ?>
                                        — <?= (int)$it['quantity'] ?> шт — <?= number_format((float)$it['subtotal'], 2, '.', ' ') ?> грн
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
