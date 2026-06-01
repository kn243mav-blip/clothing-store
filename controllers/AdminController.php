<?php

class AdminController extends PageController
{
    private PDO $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    public function action_index(): void
    {
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            $this->redirect('auth/login');
            return;
        }

        $errors = [];
        $old = [];

        if ($this->request->isPost()) {
            $old = $this->request->allPost();
            $errors = $this->validateProduct($old);

            if (empty($errors)) {
                $stmt = $this->db->prepare(
                    'INSERT INTO products (name, price, category, description, image_url, stock, sizes)
                     VALUES (:name, :price, :category, :description, :image_url, :stock, :sizes)'
                );
                $stmt->execute([
                    ':name' => trim($old['name']),
                    ':price' => (float)$old['price'],
                    ':category' => trim($old['category']),
                    ':description' => trim($old['description'] ?? ''),
                    ':image_url' => trim($old['image_url'] ?? ''),
                    ':stock' => (int)$old['stock'],
                    ':sizes' => trim($old['sizes'] ?? ''),
                ]);

                $_SESSION['flash_success'] = 'Новий товар додано в каталог.';
                $this->redirect('admin/index');
                return;
            }
        }

        $products = $this->db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();

        $categories = $this->db
            ->query('SELECT DISTINCT category FROM products WHERE category <> "" ORDER BY category')
            ->fetchAll(PDO::FETCH_COLUMN);

        $defaultCategories = ['Жінкам', 'Чоловікам', 'Аксесуари', 'Sale'];
        $categories = array_values(array_unique(array_merge($defaultCategories, $categories)));

        $this->render('admin/index', [
            'products' => $products,
            'errors' => $errors,
            'old' => $old,
            'categories' => $categories,
        ], 'Адмін-панель');
    }

    public function action_orders(): void
    {
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            $this->redirect('auth/login');
            return;
        }

        $orders = $this->db->query('SELECT o.*, u.login as user_login FROM orders o LEFT JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC')->fetchAll();

        $itemStmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = :oid');
        foreach ($orders as &$o) {
            $itemStmt->execute([':oid' => $o['id']]);
            $o['items'] = $itemStmt->fetchAll();
        }

        $this->render('admin/orders', ['orders' => $orders], 'Усі замовлення');
    }

    public function action_login(): void
    {
        // Admin login is handled via the normal auth login page.
        $this->redirect('auth/login');
    }

    public function action_logout(): void
    {
        unset($_SESSION['is_admin']);
        session_regenerate_id(true);
        $this->redirect('index/main');
    }

    private function validateProduct(array $data): array
    {
        $errors = [];

        if (trim($data['name'] ?? '') === '') {
            $errors['name'] = 'Вкажіть назву товару.';
        }

        if (($data['price'] ?? '') === '' || !is_numeric($data['price']) || (float)$data['price'] < 0) {
            $errors['price'] = 'Ціна має бути додатним числом.';
        }

        if (trim($data['category'] ?? '') === '') {
            $errors['category'] = 'Оберіть категорію.';
        }

        if (($data['stock'] ?? '') === '' || !ctype_digit((string)$data['stock'])) {
            $errors['stock'] = 'Наявність має бути цілим числом від 0.';
        }

        return $errors;
    }
}
