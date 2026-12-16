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

            if ($class_code === '' || $class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } elseif ($this->classModel->findById($class_code)) {
                $error = "Mã lớp này đã tồn tại!";
            } else {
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

            if ($class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } elseif ($this->classModel->update($id, $class_name, $major_code)) {
                header("Location: index.php?action=classes");
                exit();
            } else {
                $error = "Cập nhật lớp học thất bại!";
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
