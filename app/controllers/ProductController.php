<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');
require_once('app/models/OrderModel.php');

class ProductController {
    private $productModel;
    private $categoryModel;
    private $orderModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
        $this->orderModel = new OrderModel($this->db);
    }

    // Trong file ProductController.php
    public function index() {
        // Thay vì gọi getProducts(), Ngọc sửa thành getAll()
        $products = $this->productModel->getAll(); 
        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getAllCategories();
        // Sau đó truyền dữ liệu ra view như bình thường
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
        $keyword = $_GET['query'] ?? '';
        $products = $this->productModel->searchProducts($keyword);
        $categories = $this->categoryModel->getCategories(); 
        include 'app/views/product/list.php';
    }

    // --- QUẢN TRỊ SẢN PHẨM ---

    public function add() {
        if (!SessionHelper::isAdmin()) {
            header('Location: ' . URLROOT . '/Product?error=unauthorized');
            exit();
        }
        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/add.php';
    }

    public function save() {
        // 1. Kiểm tra quyền Admin
        if (!SessionHelper::isAdmin()) {
            if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Bạn không có quyền!']);
                exit();
            }
            die("Bạn không có quyền!");
        }

        // 2. Đọc dữ liệu (Hỗ trợ cả JSON Postman và $_POST Web)
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy dữ liệu từ JSON hoặc $_POST
            $name = $data['name'] ?? $_POST['name'] ?? '';
            $description = $data['description'] ?? $_POST['description'] ?? '';
            $price = $data['price'] ?? $_POST['price'] ?? 0;
            $category_id = $data['category_id'] ?? $_POST['category_id'] ?? null;
            $image = "";

            // Kiểm tra dữ liệu bắt buộc
            if (empty($name) || empty($price) || empty($category_id)) {
                if ($json) {
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => 'Dữ liệu thiếu name, price hoặc category_id']);
                    exit();
                }
                die("Dữ liệu không đầy đủ.");
            }

            // 3. Xử lý upload ảnh (nếu có)
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = time() . "_" . $_FILES['image']['name'];
                $targetDir = "public/uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
            }

            // 4. Lưu vào Database
            $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            // 5. Phản hồi
            if ($json) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'message' => 'Đã thêm sản phẩm ' . $name . ' thành công!']);
                exit();
            }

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
            die("Sản phẩm không tồn tại.");
        }
    }

    public function update() {
        if (!SessionHelper::isAdmin()) die("Bạn không có quyền!");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $productOld = $this->productModel->getProductById($id);
            if (!$productOld) die("Sản phẩm không tồn tại.");

            $image = $productOld->image;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $newImage = time() . "_" . $_FILES['image']['name'];
                $targetDir = "public/uploads/";
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $newImage)) {
                    if ($image && file_exists($targetDir . $image)) @unlink($targetDir . $image);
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
        if ($product) {
            if (!empty($product->image)) {
                $imagePath = "public/uploads/" . $product->image;
                if (file_exists($imagePath)) @unlink($imagePath);
            }
            $this->productModel->deleteProduct($id);
        }
        header('Location: ' . URLROOT . '/Product');
        exit();
    }

    // --- XỬ LÝ THANH TOÁN & ĐƠN HÀNG ---

    /**
     * Hiển thị trang thông báo đặt hàng thành công
     */
    public function orderConfirmation($id) {
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }

        $order = $this->orderModel->getOrderById($id);
        
        if (!$order) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }

        // Bảo mật: Chỉ cho phép người sở hữu đơn hàng hoặc Admin xem trang này
        if (!SessionHelper::isAdmin() && $order->user_id != $_SESSION['user_id']) {
            die("Bạn không có quyền xem thông tin này.");
        }

        include 'app/views/product/order_confirmation.php'; 
    }

    public function orderHistory() {
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }
        $orders = SessionHelper::isAdmin() ? $this->orderModel->getAllOrders() : $this->orderModel->getOrdersByUser($_SESSION['user_id']);
        include 'app/views/product/order_history.php';
    }

    public function orderDetail($id) {
        if (!isset($_SESSION['user_id'])) { 
            header("Location: " . URLROOT . "/Account/login"); 
            exit; 
        }

        $order = $this->orderModel->getOrderById($id);
        
        if (!$order) {
            die("Đơn hàng không tồn tại.");
        }

        if (!SessionHelper::isAdmin() && $order->user_id != $_SESSION['user_id']) {
            die("Bạn không có quyền xem đơn hàng này.");
        }

        $orderItems = $this->orderModel->getOrderItems($id);
        include 'app/views/product/order_detail_view.php';
    }
    public function apiView() {
        include 'app/views/product/api_list.php'; // Đây là file View mình sẽ tạo ở bước 2
    }
    
}