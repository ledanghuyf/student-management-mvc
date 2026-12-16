<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController {
    private $db;
    private $classModel;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    private function validateClass($class_code, $class_name, $major_code, $isEdit = false) {
        if (!$isEdit) {
            if (!preg_match('/^[A-Z0-9_-]{2,15}$/', $class_code)) {
                return "Mã lớp từ 2-15 ký tự, chỉ gồm chữ in hoa, số, '-' hoặc '_'!";
            }
            if ($this->classModel->findById($class_code)) {
                return "Mã lớp này đã tồn tại!";
            }
        }
        if ($class_name === '' || mb_strlen($class_name) < 2 || mb_strlen($class_name) > 100) {
            return "Tên lớp phải từ 2 đến 100 ký tự!";
        }
        if ($major_code === '' || !$this->majorModel->findById($major_code)) {
            return "Vui lòng chọn ngành đào tạo hợp lệ!";
        }
        return '';
    }

    public function index() {
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        $class_code = '';
        $class_name = '';
        $major_code = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');

            $error = $this->validateClass($class_code, $class_name, $major_code, false);
            if ($error === '') {
                if ($this->classModel->create($class_code, $class_name, $major_code)) {
                    header("Location: index.php?action=classes");
                    exit();
                } else {
                    $error = "Thêm mới lớp học thất bại!";
                }
            }
        }

        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');

            $error = $this->validateClass($id, $class_name, $major_code, true);
            if ($error === '') {
                if ($this->classModel->update($id, $class_name, $major_code)) {
                    header("Location: index.php?action=classes");
                    exit();
                } else {
                    $error = "Cập nhật lớp học thất bại!";
                }
            }
            $class['class_name'] = $class_name;
            $class['major_code'] = $major_code;
        }

        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if ($class) {
            $this->classModel->delete($id);
        }
        header("Location: index.php?action=classes");
        exit();
    }
}
