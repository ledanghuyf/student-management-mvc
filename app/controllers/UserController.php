<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController {
    private $db;
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Chỉ quản trị viên mới có quyền quản lý người dùng!</h3>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
    }

    public function index() {
        $users = $this->userModel->all();
        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create() {
        $error = '';
        $username = '';
        $role = 'user';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

            if ($username === '' || $password === '') {
                $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
            } elseif ($this->userModel->findByUsername($username)) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } else {
                if ($this->userModel->create($username, $password, $role)) {
                    header("Location: index.php?action=users");
                    exit();
                } else {
                    $error = "Thêm mới người dùng thất bại!";
                }
            }
        }

        require_once __DIR__ . '/../views/users/create.php';
    }

    public function edit($id) {
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            header("Location: index.php?action=users");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
            $password = trim($_POST['password'] ?? '');

            if ($this->userModel->update($id, $role, $password)) {
                if ($_SESSION['user']['username'] === $id) {
                    $_SESSION['user']['role'] = $role;
                }
                header("Location: index.php?action=users");
                exit();
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
            $user['role'] = $role;
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function delete($id) {
        if ($_SESSION['user']['username'] === $id) {
            header("Location: index.php?action=users&error=self_delete");
            exit();
        }
        $user = $this->userModel->findByUsername($id);
        if ($user) {
            $this->userModel->delete($id);
        }
        header("Location: index.php?action=users");
        exit();
    }
}
