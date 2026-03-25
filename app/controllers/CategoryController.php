<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class CategoryController {
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // Hiển thị danh sách danh mục
    public function index() {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    // Hiển thị form thêm mới
    public function add() {
        if (!SessionHelper::isAdmin()) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
        include 'app/views/category/add.php';
    }

    // Lưu danh mục mới vào DB
    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isAdmin()) {
            $name = $_POST['name'];
            $description = $_POST['description'];
            if ($this->categoryModel->addCategory($name, $description)) {
                header('Location: ' . URLROOT . '/Category/index');
            }
        }
    }

    // Hiển thị form chỉnh sửa
    public function edit($id) {
        if (!SessionHelper::isAdmin()) exit();
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            include 'app/views/category/edit.php';
        }
    }

    // Cập nhật dữ liệu chỉnh sửa
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isAdmin()) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            if ($this->categoryModel->updateCategory($id, $name, $description)) {
                header('Location: ' . URLROOT . '/Category/index');
            }
        }
    }

    // Xóa danh mục
    public function delete($id) {
        if (SessionHelper::isAdmin()) {
            if ($this->categoryModel->deleteCategory($id)) {
                header('Location: ' . URLROOT . '/Category/index');
            } else {
                echo "<script>alert('Không thể xóa danh mục này vì vẫn còn sản phẩm bên trong!'); window.location.href='".URLROOT."/Category/index';</script>";
            }
        }
    }
}