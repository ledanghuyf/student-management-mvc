<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $db;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    private function validateMajor($major_code, $major_name, $isEdit = false) {
        if (!$isEdit) {
            if (!preg_match('/^[A-Z0-9]{2,5}$/', $major_code)) {
                return "Mã ngành từ 2-5 ký tự, chỉ gồm chữ in hoa và số!";
            }
            if ($this->majorModel->findById($major_code)) {
                return "Mã ngành này đã tồn tại!";
            }
        }
        if ($major_name === '' || mb_strlen($major_name) < 2 || mb_strlen($major_name) > 100) {
            return "Tên ngành đào tạo phải từ 2 đến 100 ký tự!";
        }
        return '';
    }

    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        $major_code = '';
        $major_name = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code'] ?? ''));
            $major_name = trim($_POST['major_name'] ?? '');

            $error = $this->validateMajor($major_code, $major_name, false);
            if ($error === '') {
                if ($this->majorModel->create($major_code, $major_name)) {
                    header("Location: index.php?action=majors");
                    exit();
                } else {
                    $error = "Thêm mới ngành đào tạo thất bại!";
                }
            }
        }

        require_once __DIR__ . '/../views/majors/create.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name = trim($_POST['major_name'] ?? '');

            $error = $this->validateMajor($id, $major_name, true);
            if ($error === '') {
                if ($this->majorModel->update($id, $major_name)) {
                    header("Location: index.php?action=majors");
                    exit();
                } else {
                    $error = "Cập nhật ngành đào tạo thất bại!";
                }
            }
            $major['major_name'] = $major_name;
        }

        require_once __DIR__ . '/../views/majors/edit.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if ($major) {
            $this->majorModel->delete($id);
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
