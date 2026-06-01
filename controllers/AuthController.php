<?php

class AuthController extends PageController
{
    private PDO $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    public function action_register(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('auth/profile');
            return;
        }

        $errors = [];
        $old = [];

        if ($this->request->isPost()) {
            $old = $this->request->allPost();
            $errors = $this->validateRegister($old);

            if (empty($errors)) {
                $stmt = $this->db->prepare(
                    'INSERT INTO users (login, password, email, first_name, last_name, phone, city, gender, about)
                     VALUES (:login, :password, :email, :first_name, :last_name, :phone, :city, :gender, :about)'
                );
                $stmt->execute([
                    ':login' => trim($old['login']),
                    ':password' => password_hash($old['password'], PASSWORD_DEFAULT),
                    ':email' => trim($old['email']),
                    ':first_name' => trim($old['first_name']),
                    ':last_name' => trim($old['last_name']),
                    ':phone' => trim($old['phone'] ?? ''),
                    ':city' => trim($old['city'] ?? ''),
                    ':gender' => $old['gender'] ?? '',
                    ':about' => trim($old['about'] ?? ''),
                ]);

                session_regenerate_id(true);
                $_SESSION['user_id'] = $this->db->lastInsertId();
                $_SESSION['user_login'] = trim($old['login']);
                $this->redirect('auth/profile');
                return;
            }
        }

        $this->render('auth/register', [
            'errors' => $errors,
            'old' => $old,
        ], 'Реєстрація');
    }

    public function action_login(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('auth/profile');
            return;
        }

        $error = '';

        if ($this->request->isPost()) {
            $login = trim($this->request->post('login', ''));
            $password = $this->request->post('password', '');

            if ($login === '' || $password === '') {
                $error = 'Введіть логін та пароль.';
            } else {
                $stmt = $this->db->prepare('SELECT * FROM users WHERE login = :login');
                $stmt->execute([':login' => $login]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_login'] = $user['login'];
                    $_SESSION['is_admin'] = !empty($user['is_admin']);

                    if (!empty($user['is_admin'])) {
                        $this->redirect('admin/index');
                    } else {
                        $this->redirect('auth/profile');
                    }
                    return;
                }

                // Bootstrap admin if none exists and the posted password equals ADMIN_PASSWORD
                $count = (int)$this->db->query('SELECT COUNT(*) FROM users WHERE is_admin = 1')->fetchColumn();
                if ($count === 0 && $password !== '' && $password === ADMIN_PASSWORD) {
                    $adminLogin = $login !== '' ? $login : 'admin';

                    // If a user with this login exists, promote them; otherwise create new admin user
                    $stmt = $this->db->prepare('SELECT id FROM users WHERE login = :login');
                    $stmt->execute([':login' => $adminLogin]);
                    $existing = $stmt->fetch();

                    if ($existing) {
                        $this->db->prepare('UPDATE users SET password = :password, is_admin = 1 WHERE id = :id')
                            ->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':id' => $existing['id']]);
                        $userId = $existing['id'];
                    } else {
                        $this->db->prepare(
                            'INSERT INTO users (login, password, email, first_name, last_name, is_admin) VALUES (:login, :password, :email, :first_name, :last_name, 1)'
                        )->execute([
                            ':login' => $adminLogin,
                            ':password' => password_hash($password, PASSWORD_DEFAULT),
                            ':email' => $adminLogin . '@example.com',
                            ':first_name' => 'Admin',
                            ':last_name' => 'User',
                        ]);
                        $userId = $this->db->lastInsertId();
                    }

                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_login'] = $adminLogin;
                    $_SESSION['is_admin'] = true;
                    $this->redirect('admin/index');
                    return;
                }

                $error = 'Невірний логін або пароль.';
            }
        }

        $this->render('auth/login', ['error' => $error], 'Вхід');
    }

    public function action_profile(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
            return;
        }

        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->action_logout();
            return;
        }

        $this->render('auth/profile', ['user' => $user], 'Профіль');
    }

    public function action_orders(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
            return;
        }

        $stmt = $this->db->prepare('SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute([':uid' => $_SESSION['user_id']]);
        $orders = $stmt->fetchAll();

        $itemStmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = :oid');
        foreach ($orders as &$o) {
            $itemStmt->execute([':oid' => $o['id']]);
            $o['items'] = $itemStmt->fetchAll();
        }

        $this->render('auth/orders', ['orders' => $orders], 'Мої замовлення');
    }

    public function action_edit(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
            return;
        }

        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->action_logout();
            return;
        }

        $errors = [];

        if ($this->request->isPost()) {
            $data = $this->request->allPost();
            $errors = $this->validateEdit($data);

            if (empty($errors)) {
                $stmt = $this->db->prepare(
                    'UPDATE users SET email = :email, first_name = :first_name, last_name = :last_name,
                     phone = :phone, city = :city, gender = :gender, about = :about WHERE id = :id'
                );
                $stmt->execute([
                    ':email' => trim($data['email']),
                    ':first_name' => trim($data['first_name']),
                    ':last_name' => trim($data['last_name']),
                    ':phone' => trim($data['phone'] ?? ''),
                    ':city' => trim($data['city'] ?? ''),
                    ':gender' => $data['gender'] ?? '',
                    ':about' => trim($data['about'] ?? ''),
                    ':id' => $user['id'],
                ]);

                $_SESSION['flash_success'] = 'Профіль оновлено.';
                $this->redirect('auth/profile');
                return;
            }

            $user = array_merge($user, $data);
        }

        $this->render('auth/edit', [
            'user' => $user,
            'errors' => $errors,
        ], 'Редагувати профіль');
    }

    public function action_logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_login'], $_SESSION['is_admin']);
        session_regenerate_id(true);
        $this->redirect('index/main');
    }

    public function action_delete(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
            return;
        }

        if ($this->request->isPost()) {
            $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
            $stmt->execute([':id' => $_SESSION['user_id']]);
            unset($_SESSION['user_id'], $_SESSION['user_login'], $_SESSION['is_admin']);
            session_regenerate_id(true);

            $_SESSION['flash_success'] = 'Ваш акаунт видалено.';
            $this->redirect('index/main');
            return;
        }

        $this->render('auth/delete', [], 'Видалення акаунту');
    }

    private function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    private function validateRegister(array $data): array
    {
        $errors = [];
        $login = trim($data['login'] ?? '');

        if ($login === '') {
            $errors['login'] = 'Логін є обовʼязковим.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $login)) {
            $errors['login'] = 'Логін: 3-30 символів, латинські літери, цифри або _.';
        } else {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE login = :login');
            $stmt->execute([':login' => $login]);
            if ($stmt->fetch()) {
                $errors['login'] = 'Цей логін вже зайнятий.';
            }
        }

        $password = $data['password'] ?? '';
        $len = function_exists('mb_strlen') ? mb_strlen($password) : strlen($password);
        if ($password === '') {
            $errors['password'] = 'Пароль є обовʼязковим.';
        } elseif ($len < 6) {
            $errors['password'] = 'Пароль має бути не менше 6 символів.';
        }

        if ($password !== ($data['password_confirm'] ?? '')) {
            $errors['password_confirm'] = 'Паролі не збігаються.';
        }

        return array_merge($errors, $this->validateEdit($data));
    }

    private function validateEdit(array $data): array
    {
        $errors = [];
        $email = trim($data['email'] ?? '');

        if ($email === '') {
            $errors['email'] = 'E-mail є обовʼязковим.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Невірний формат E-mail.';
        }

        if (trim($data['first_name'] ?? '') === '') {
            $errors['first_name'] = 'Імʼя є обовʼязковим.';
        }

        if (trim($data['last_name'] ?? '') === '') {
            $errors['last_name'] = 'Прізвище є обовʼязковим.';
        }

        return $errors;
    }
}
