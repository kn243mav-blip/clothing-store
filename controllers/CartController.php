<?php

class CartController extends PageController
{
    private PDO $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    public function action_index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $total = 0;

        if (!empty($cart)) {
            $ids = array_map('intval', array_keys($cart));
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
            $stmt->execute($ids);

            $products = [];
            foreach ($stmt->fetchAll() as $product) {
                $products[$product['id']] = $product;
            }

            foreach ($cart as $prodId => $sizesArr) {
                $prodId = (int)$prodId;
                $product = $products[$prodId] ?? null;
                if (!$product) continue;

                if (!is_array($sizesArr)) {
                    $sizesArr = ['' => (int)$sizesArr];
                }

                foreach ($sizesArr as $size => $quantity) {
                    $quantity = max(0, (int)$quantity);
                    if ($quantity <= 0) continue;
                    $subtotal = (float)$product['price'] * $quantity;
                    $items[] = [
                        'product' => $product,
                        'size' => $size,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ];
                    $total += $subtotal;
                }
            }
        }

        $this->render('cart/index', [
            'items' => $items,
            'total' => $total,
        ], 'Кошик');
    }

    public function action_add(): void
    {
        if ($this->request->isPost()) {
            $id = (int)$this->request->post('id', 0);
            $size = trim((string)$this->request->post('size', ''));
            if ($id > 0) {
                $stmt = $this->db->prepare('SELECT stock FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $stock = (int)($stmt->fetchColumn() ?: 0);

                if (!isset($_SESSION['cart'][$id]) || !is_array($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id] = [];
                }

                $currentSizeQty = (int)($_SESSION['cart'][$id][$size] ?? 0);
                $totalInCart = array_sum($_SESSION['cart'][$id]);

                if ($totalInCart < $stock) {
                    $_SESSION['cart'][$id][$size] = $currentSizeQty + 1;
                    $_SESSION['flash_success'] = 'Товар додано у кошик.';
                } else {
                    $_SESSION['flash_success'] = 'Цього товару більше немає в наявності.';
                }
            }
        }

        $this->redirect('catalog/list');
    }

    public function action_update(): void
    {
        if ($this->request->isPost()) {
            $posted = $this->request->post('quantity', []);
            foreach (($posted ?? []) as $id => $q) {
                $id = (int)$id;
                $stmt = $this->db->prepare('SELECT stock FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $stock = (int)($stmt->fetchColumn() ?: 0);

                if (is_array($q)) {
                    foreach ($q as $size => $qty) {
                        $qty = max(0, (int)$qty);
                        if ($qty === 0) {
                            unset($_SESSION['cart'][$id][$size]);
                        } else {
                            $otherSum = 0;
                            if (!empty($_SESSION['cart'][$id]) && is_array($_SESSION['cart'][$id])) {
                                foreach ($_SESSION['cart'][$id] as $s => $val) {
                                    if ($s !== $size) $otherSum += (int)$val;
                                }
                            }
                            $allowed = min($qty, max(0, $stock - $otherSum));
                            $_SESSION['cart'][$id][$size] = $allowed;
                        }
                    }
                    if (empty($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
                } else {
                    $qty = max(0, (int)$q);
                    if ($qty === 0) {
                        unset($_SESSION['cart'][$id]);
                    } else {
                        $_SESSION['cart'][$id] = ['' => min($qty, $stock)];
                    }
                }
            }
            $_SESSION['flash_success'] = 'Кошик оновлено.';
        }

        $this->redirect('cart/index');
    }

    public function action_checkout(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_success'] = 'Для оформлення замовлення потрібно ввійти.';
            $this->redirect('auth/login');
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $_SESSION['flash_success'] = 'Кошик порожній.';
            $this->redirect('cart/index');
            return;
        }

        try {
            $this->db->beginTransaction();

            // Validate stock per product (sum across sizes)
            $total = 0.0;
            $itemsData = [];
            $requested = [];

            foreach ($cart as $pid => $sizesArr) {
                $pid = (int)$pid;
                if (!is_array($sizesArr)) {
                    $sizesArr = ['' => (int)$sizesArr];
                }
                $sum = 0;
                foreach ($sizesArr as $sz => $q) {
                    $sum += max(0, (int)$q);
                }
                $requested[$pid] = $sum;
            }

            foreach ($requested as $pid => $sum) {
                if ($sum <= 0) continue;
                $stmt = $this->db->prepare('SELECT id, name, price, stock FROM products WHERE id = :id');
                $stmt->execute([':id' => $pid]);
                $product = $stmt->fetch();
                if (!$product) {
                    $this->db->rollBack();
                    $_SESSION['flash_success'] = 'Товар не знайдено (ID: ' . $pid . ')';
                    $this->redirect('cart/index');
                    return;
                }
                if ((int)$product['stock'] < $sum) {
                    $this->db->rollBack();
                    $_SESSION['flash_success'] = 'Не достатньо товару "' . $product['name'] . '" в наявності.';
                    $this->redirect('cart/index');
                    return;
                }
            }

            // Calculate totals and prepare items
            foreach ($cart as $pid => $sizesArr) {
                $pid = (int)$pid;
                if (!is_array($sizesArr)) {
                    $sizesArr = ['' => (int)$sizesArr];
                }
                $stmt = $this->db->prepare('SELECT id, name, price FROM products WHERE id = :id');
                $stmt->execute([':id' => $pid]);
                $product = $stmt->fetch();
                if (!$product) continue;

                foreach ($sizesArr as $sz => $q) {
                    $qty = max(0, (int)$q);
                    if ($qty <= 0) continue;
                    $unitPrice = (float)$product['price'];
                    $subtotal = $unitPrice * $qty;
                    $total += $subtotal;
                    $itemsData[] = [
                        'product_id' => $product['id'],
                        'product_name' => $product['name'],
                        'unit_price' => $unitPrice,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                        'size' => $sz,
                    ];
                }
            }

            // Insert order
            $stmt = $this->db->prepare('INSERT INTO orders (user_id, total, status) VALUES (:user_id, :total, :status)');
            $stmt->execute([':user_id' => $_SESSION['user_id'], ':total' => $total, ':status' => 'confirmed']);
            $orderId = $this->db->lastInsertId();

            // Insert items and decrement stock per product
            $itemStmt = $this->db->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal, size) VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :subtotal, :size)');
            $stockStmt = $this->db->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');

            // Group decrements by product id
            $decrements = [];
            foreach ($itemsData as $it) {
                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $it['product_id'],
                    ':product_name' => $it['product_name'],
                    ':unit_price' => $it['unit_price'],
                    ':quantity' => $it['quantity'],
                    ':subtotal' => $it['subtotal'],
                    ':size' => $it['size'],
                ]);

                if (!isset($decrements[$it['product_id']])) $decrements[$it['product_id']] = 0;
                $decrements[$it['product_id']] += $it['quantity'];
            }

            foreach ($decrements as $pid => $qty) {
                $stockStmt->execute([':qty' => $qty, ':id' => $pid]);
            }

            $this->db->commit();

            // Clear cart
            unset($_SESSION['cart']);

            $_SESSION['flash_success'] = 'Замовлення оформлено. Номер замовлення #' . $orderId;
            $this->redirect('auth/orders');
            return;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $_SESSION['flash_success'] = 'Помилка при оформленні замовлення: ' . $e->getMessage();
            $this->redirect('cart/index');
            return;
        }
    }

    public function action_remove(): void
    {
        $id = (int)$this->request->post('remove_id', $this->request->get('id', 0));
        $size = trim((string)$this->request->post('remove_size', $this->request->get('size', '')));

        if ($id > 0) {
            if ($size !== '') {
                if (isset($_SESSION['cart'][$id][$size])) {
                    unset($_SESSION['cart'][$id][$size]);
                }
                if (empty($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
            } else {
                unset($_SESSION['cart'][$id]);
            }
            $_SESSION['flash_success'] = 'Товар прибрано з кошика.';
        }

        $this->redirect('cart/index');
    }

    public function action_clear(): void
    {
        unset($_SESSION['cart']);
        $_SESSION['flash_success'] = 'Кошик очищено.';
        $this->redirect('cart/index');
    }
}
