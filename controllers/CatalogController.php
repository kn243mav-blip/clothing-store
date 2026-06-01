<?php

class CatalogController extends PageController
{
    private PDO $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    public function action_list(): void
    {
        $category = trim((string)$this->request->get('category', ''));
        $q = trim((string)$this->request->get('q', ''));

        // Build dynamic query with optional category and search
        $where = [];
        $params = [];

        if ($category !== '') {
            $where[] = 'category = :category';
            $params[':category'] = $category;
        }

        if ($q !== '') {
            $where[] = '(name LIKE :q OR description LIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }

        if (!empty($where)) {
            $sql = 'SELECT * FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $this->db->query('SELECT * FROM products ORDER BY id DESC');
        }

        $products = $stmt->fetchAll();
        $categories = $this->db
            ->query('SELECT DISTINCT category FROM products WHERE category <> "" ORDER BY category')
            ->fetchAll(PDO::FETCH_COLUMN);

        $this->render('catalog/list', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $category,
            'q' => $q,
        ], 'Каталог одягу');
    }

    public function action_create(): void
    {
        if (empty($_SESSION['is_admin'])) {
            $this->redirect('auth/login');
            return;
        }

        $errors = [];
        $old = [];

        if ($this->request->isPost()) {
            $old = $this->request->allPost();
            $errors = $this->validate($old);

            if (empty($errors)) {
                // Handle uploaded image
                $imageUrl = '';
                if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $file = $_FILES['image'];
                    if ($file['error'] === UPLOAD_ERR_OK) {
                        // detect mime type with fallbacks in case ext-fileinfo is not available
                        $mime = '';
                        if (class_exists('finfo')) {
                            $finfo = new finfo(FILEINFO_MIME_TYPE);
                            $mime = $finfo->file($file['tmp_name']);
                        } elseif (function_exists('mime_content_type')) {
                            $mime = mime_content_type($file['tmp_name']);
                        } elseif (function_exists('getimagesize')) {
                            $info = @getimagesize($file['tmp_name']);
                            $mime = $info['mime'] ?? '';
                        } else {
                            $mime = $file['type'] ?? '';
                        }
                        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
                        if (!isset($allowed[$mime])) {
                            $errors[] = 'Недопустимий формат зображення.';
                        } elseif ($file['size'] > 5 * 1024 * 1024) {
                            $errors[] = 'Файл занадто великий (макс 5MB).';
                        } else {
                            $ext = $allowed[$mime];
                            $name = bin2hex(random_bytes(8)) . '.' . $ext;
                            $uploadDir = ROOT_DIR . '/data/uploads';
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            $dest = $uploadDir . '/' . $name;
                            if (move_uploaded_file($file['tmp_name'], $dest)) {
                                $imageUrl = 'data/uploads/' . $name;
                            } else {
                                $errors[] = 'Не вдалося зберегти файл.';
                            }
                        }
                    } else {
                        $errors[] = 'Помилка завантаження файлу.';
                    }
                }

                if (empty($errors)) {
                    $stmt = $this->db->prepare(
                        'INSERT INTO products (name, price, category, description, stock, image_url, sizes) VALUES (:name, :price, :category, :description, :stock, :image_url, :sizes)'
                    );
                    $stmt->execute([
                        ':name' => trim($old['name']),
                        ':price' => (float)$old['price'],
                        ':category' => trim($old['category'] ?? ''),
                        ':description' => trim($old['description'] ?? ''),
                        ':stock' => (int)($old['stock'] ?? 0),
                        ':image_url' => $imageUrl,
                        ':sizes' => trim($old['sizes'] ?? ''),
                    ]);

                    $_SESSION['flash_success'] = 'Товар "' . trim($old['name']) . '" додано.';
                    $this->redirect('catalog/list');
                    return;
                }
            }
        }

        $this->render('catalog/create', [
            'errors' => $errors,
            'old' => $old,
        ], 'Додати товар');
    }

    public function action_edit(): void
    {
        if (empty($_SESSION['is_admin'])) {
            $this->redirect('auth/login');
            return;
        }

        $id = (int)$this->request->get('id', 0);
        if ($id <= 0) {
            $this->redirect('catalog/list');
            return;
        }

        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $this->redirect('catalog/list');
            return;
        }

        $errors = [];

        if ($this->request->isPost()) {
            $data = $this->request->allPost();
            $errors = $this->validate($data);

            if (empty($errors)) {
                // Image handling: remove existing or replace with uploaded
                $imageUrl = $product['image_url'] ?? '';
                if (!empty($this->request->post('remove_image'))) {
                    // remove existing file
                    if (!empty($imageUrl)) {
                        $path = ROOT_DIR . '/' . ltrim($imageUrl, '/');
                        if (is_file($path)) {
                            @unlink($path);
                        }
                        $imageUrl = '';
                    }
                }

                if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $file = $_FILES['image'];
                    if ($file['error'] === UPLOAD_ERR_OK) {
                        // detect mime type with fallbacks in case ext-fileinfo is not available
                        $mime = '';
                        if (class_exists('finfo')) {
                            $finfo = new finfo(FILEINFO_MIME_TYPE);
                            $mime = $finfo->file($file['tmp_name']);
                        } elseif (function_exists('mime_content_type')) {
                            $mime = mime_content_type($file['tmp_name']);
                        } elseif (function_exists('getimagesize')) {
                            $info = @getimagesize($file['tmp_name']);
                            $mime = $info['mime'] ?? '';
                        } else {
                            $mime = $file['type'] ?? '';
                        }
                        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
                        if (!isset($allowed[$mime])) {
                            $errors[] = 'Недопустимий формат зображення.';
                        } elseif ($file['size'] > 5 * 1024 * 1024) {
                            $errors[] = 'Файл занадто великий (макс 5MB).';
                        } else {
                            $ext = $allowed[$mime];
                            $name = bin2hex(random_bytes(8)) . '.' . $ext;
                            $uploadDir = ROOT_DIR . '/data/uploads';
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            $dest = $uploadDir . '/' . $name;
                            if (move_uploaded_file($file['tmp_name'], $dest)) {
                                // delete old file
                                if (!empty($imageUrl)) {
                                    $oldPath = ROOT_DIR . '/' . ltrim($imageUrl, '/');
                                    if (is_file($oldPath)) {
                                        @unlink($oldPath);
                                    }
                                }
                                $imageUrl = 'data/uploads/' . $name;
                            } else {
                                $errors[] = 'Не вдалося зберегти файл.';
                            }
                        }
                    } else {
                        $errors[] = 'Помилка завантаження файлу.';
                    }
                }

                if (empty($errors)) {
                    $stmt = $this->db->prepare(
                        'UPDATE products SET name = :name, price = :price, category = :category, description = :description, stock = :stock, image_url = :image_url, sizes = :sizes WHERE id = :id'
                    );
                    $stmt->execute([
                        ':name' => trim($data['name']),
                        ':price' => (float)$data['price'],
                        ':category' => trim($data['category'] ?? ''),
                        ':description' => trim($data['description'] ?? ''),
                        ':stock' => (int)($data['stock'] ?? 0),
                        ':image_url' => $imageUrl,
                        ':sizes' => trim($data['sizes'] ?? ''),
                        ':id' => $id,
                    ]);

                    $_SESSION['flash_success'] = 'Товар оновлено.';
                    $this->redirect('catalog/list');
                    return;
                }
            }

            $product = array_merge($product, $data);
        }

        $this->render('catalog/edit', [
            'product' => $product,
            'errors' => $errors,
        ], 'Редагувати товар');
    }

    public function action_delete(): void
    {
        if (empty($_SESSION['is_admin'])) {
            $this->redirect('auth/login');
            return;
        }

        if ($this->request->isPost()) {
            $id = (int)$this->request->post('id', 0);
            if ($id > 0) {
                // delete image file if exists
                $stmt = $this->db->prepare('SELECT image_url FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $img = $stmt->fetchColumn();
                if ($img) {
                    $path = ROOT_DIR . '/' . ltrim($img, '/');
                    if (is_file($path)) {
                        @unlink($path);
                    }
                }

                $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $_SESSION['flash_success'] = 'Товар видалено.';
            }
        }

        $this->redirect('catalog/list');
    }

    private function validate(array $data): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Назва є обовʼязковою.';
        }

        $price = $data['price'] ?? '';
        if ($price === '' || $price === null) {
            $errors['price'] = 'Ціна є обовʼязковою.';
        } elseif (!is_numeric($price) || (float)$price < 0) {
            $errors['price'] = 'Ціна має бути додатним числом.';
        }

        $stock = $data['stock'] ?? 0;
        if (!ctype_digit((string)$stock)) {
            $errors['stock'] = 'Наявність має бути цілим числом від 0.';
        }

        return $errors;
    }

    public function action_view(): void
    {
        $id = (int)$this->request->get('id', 0);
        if ($id <= 0) {
            $this->redirect('catalog/list');
            return;
        }

        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $this->redirect('catalog/list');
            return;
        }

        $avgStmt = $this->db->prepare('SELECT AVG(rating) as avg_rating, COUNT(*) as reviews_count FROM reviews WHERE product_id = :id');
        $avgStmt->execute([':id' => $id]);
        $avg = $avgStmt->fetch();

        $reviewsStmt = $this->db->prepare('SELECT r.*, u.login as user_login FROM reviews r LEFT JOIN users u ON u.id = r.user_id WHERE product_id = :id ORDER BY created_at DESC');
        $reviewsStmt->execute([':id' => $id]);
        $reviews = $reviewsStmt->fetchAll();

        $this->render('catalog/view', [
            'product' => $product,
            'avg' => $avg,
            'reviews' => $reviews,
        ], $product['name'] ?? 'Товар');
    }

    public function action_review(): void
    {
        if (!$this->request->isPost()) {
            $this->redirect('catalog/list');
            return;
        }

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_success'] = 'Щоб залишити відгук, будь ласка, увійдіть.';
            $this->redirect('auth/login');
            return;
        }

        $productId = (int)$this->request->post('product_id', 0);
        $rating = (int)$this->request->post('rating', 0);
        $comment = trim((string)$this->request->post('comment', ''));

        if ($productId <= 0 || $rating < 1 || $rating > 5) {
            $_SESSION['flash_success'] = 'Невірні дані для відгуку.';
            $this->redirect('catalog/view&id=' . $productId);
            return;
        }

        $stmt = $this->db->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (:product_id, :user_id, :rating, :comment)');
        $stmt->execute([
            ':product_id' => $productId,
            ':user_id' => $_SESSION['user_id'],
            ':rating' => $rating,
            ':comment' => $comment,
        ]);

        $_SESSION['flash_success'] = 'Дякуємо за відгук.';
        $this->redirect('catalog/view&id=' . $productId);
    }
}
