<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController {
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index() {
        // QUAN TRỌNG: Phải lấy cả danh mục để hiển thị thanh lọc
        $categories = $this->categoryModel->getCategories();
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    public function category($id) {
        // Lấy lại danh sách danh mục để thanh menu không bị biến mất
        $categories = $this->categoryModel->getCategories();
        // Chỉ lấy sản phẩm thuộc danh mục đã chọn
        $products = $this->productModel->getProductsByCategory($id);
        include 'app/views/product/list.php';
    }

    // --- Các hàm Show, Add, Save, Edit, Update, Delete giữ nguyên logic cũ của bạn ---
    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) include 'app/views/product/show.php';
        else echo "Không tìm thấy sản phẩm.";
    }

    public function add() {
        $categories = $this->categoryModel->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $image = "";

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = time() . "_" . $_FILES['image']['name'];
                $targetDir = __DIR__ . '/../../public/uploads/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);
            if (is_array($result)) {
                $errors = $result;
                $categories = $this->categoryModel->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /NguyenTheNgoc/Product');
                exit();
            }
        }
    }

    public function edit($id) {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        if ($product) include 'app/views/product/edit.php';
        else echo "Không thấy sản phẩm.";
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $productOld = $this->productModel->getProductById($id);
            $image = $productOld->image;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $newImage = time() . "_" . $_FILES['image']['name'];
                $targetDir = __DIR__ . '/../../public/uploads/';
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $newImage)) {
                    $image = $newImage;
                }
            }

            if ($this->productModel->updateProduct($id, $_POST['name'], $_POST['description'], $_POST['price'], $_POST['category_id'], $image)) {
                header('Location: /NguyenTheNgoc/Product');
                exit();
            }
        }
    }

    public function delete($id) {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /NguyenTheNgoc/Product');
            exit();
        }
    }
    public function search() {
        $keyword = isset($_GET['query']) ? $_GET['query'] : '';
        // $this->productModel là đối tượng đã được khởi tạo trong constructor của Controller
        $products = $this->productModel->searchProducts($keyword);
        $categories = $this->categoryModel->getCategories(); // Để hiện thanh danh mục
        
        include 'app/views/product/list.php';
    }
}