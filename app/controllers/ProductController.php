<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class ProductController {
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    // --- HIỂN THỊ & TÌM KIẾM ---

    public function index() {
        $categories = $this->categoryModel->getCategories();
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    public function category($id) {
        $categories = $this->categoryModel->getCategories();
        $products = $this->productModel->getProductsByCategory($id);
        include 'app/views/product/list.php';
    }

    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    public function search() {
        $keyword = isset($_GET['query']) ? $_GET['query'] : '';
        $products = $this->productModel->searchProducts($keyword);
        $categories = $this->categoryModel->getCategories(); 
        include 'app/views/product/list.php';
    }

    // --- QUẢN LÝ SẢN PHẨM (ADMIN) ---

    public function add() {
        if (!SessionHelper::isAdmin()) {
            header('Location: ' . URLROOT . '/Product?error=unauthorized');
            exit();
        }
        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/add.php';
    }

    public function save() {
        if (!SessionHelper::isAdmin()) die("Bạn không có quyền!");
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $image = "";

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = time() . "_" . $_FILES['image']['name'];
                $targetDir = "public/uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
            }

            $this->productModel->addProduct($name, $description, $price, $category_id, $image);
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
    }

    public function edit($id) {
        if (!SessionHelper::isAdmin()) {
            header('Location: ' . URLROOT . '/Product?error=unauthorized');
            exit();
        }
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    public function update() {
        if (!SessionHelper::isAdmin()) die("Bạn không có quyền!");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $productOld = $this->productModel->getProductById($id);
            $image = $productOld->image;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $newImage = time() . "_" . $_FILES['image']['name'];
                $targetDir = "public/uploads/";
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $newImage)) {
                    if ($image && file_exists($targetDir . $image)) unlink($targetDir . $image);
                    $image = $newImage;
                }
            }

            $this->productModel->updateProduct($id, $_POST['name'], $_POST['description'], $_POST['price'], $_POST['category_id'], $image);
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
    }

    public function delete($id) {
        if (!SessionHelper::isAdmin()) exit();
        
        $product = $this->productModel->getProductById($id);
        if ($product && $product->image) {
            $imagePath = "public/uploads/" . $product->image;
            if (file_exists($imagePath)) @unlink($imagePath);
        }

        if ($this->productModel->deleteProduct($id)) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
    }

    // --- QUẢN LÝ ĐƠN HÀNG ---

    public function orderHistory() {
        // 1. Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }
        
        require_once 'app/models/OrderModel.php';
        $orderModel = new OrderModel($this->db);
    
        // 2. Check phân quyền: Admin xem tất cả, Khách xem của mình
        if (SessionHelper::isAdmin()) {
            $orders = $orderModel->getAllOrders();
        } else {
            $orders = $orderModel->getOrdersByUser($_SESSION['user_id']);
        }
    
        include 'app/views/product/order_history.php';
    }

    public function orderDetail($orderId) {
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }

        require_once 'app/models/OrderModel.php';
        $orderModel = new OrderModel($this->db);
        
        $order = $orderModel->getOrderById($orderId);

        // Bảo mật: Nếu không tìm thấy đơn hàng hoặc khách hàng xem trộm đơn của người khác
        if (!$order || (!SessionHelper::isAdmin() && $order->user_id != $_SESSION['user_id'])) {
            header("Location: " . URLROOT . "/Product/orderHistory?error=denied");
            exit();
        }

        $details = $orderModel->getOrderDetails($orderId);
        include 'app/views/product/order_detail_view.php';
    }

    public function orderConfirmation($orderId) {
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }

        require_once 'app/models/OrderModel.php';
        $orderModel = new OrderModel($this->db);
        $order = $orderModel->getOrderById($orderId);
        
        if ($order) {
            include 'app/views/product/order_confirmation.php';
        } else {
            header("Location: " . URLROOT . "/Product");
            exit();
        }
    }
}