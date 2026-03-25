<?php
class AdminController {
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->productModel = new ProductModel($db);
        $this->categoryModel = new CategoryModel($db);
        
        // Chèn kiểm tra quyền Admin ở đây nếu cần
    }

    public function index() {
        $products = $this->productModel->getAll();
        include 'app/views/admin/index.php'; // Bạn cần tạo thêm folder views/admin
    }

    public function edit($id) {
        $product = $this->productModel->getById($id);
        $categories = $this->categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            
            // Xử lý upload ảnh
            if (isset($_FILES['image']) && $_FILES['image']['name']) {
                $image = $_FILES['image']['name'];
                $target = "public/uploads/" . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
            } else {
                $image = $product->image; // Giữ nguyên ảnh cũ
            }

            if ($this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image)) {
                header('Location: /NguyenTheNgoc/Admin');
                exit;
            }
        }
        include 'app/views/admin/edit.php';
    }
}