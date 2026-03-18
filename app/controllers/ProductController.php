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

    // --- QUẢN LÝ SẢN PHẨM (CRUD) ---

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
                header('Location: ' . URLROOT . '/Product');
                exit();
            }
        }
    }

    public function edit($id) {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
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
                header('Location: ' . URLROOT . '/Product');
                exit();
            }
        }
    }

    public function delete($id) {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
    }

    // --- GIỎ HÀNG (CART) ---

    public function cart() {
        $categories = $this->categoryModel->getCategories();
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/product/cart.php';
    }

    public function addToCart($id) {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }

        $item = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image,
            'quantity' => 1
        ];

        if (isset($_SESSION['cart'])) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$id] = $item;
            }
        } else {
            $_SESSION['cart'] = [$id => $item];
        }

        header('Location: ' . URLROOT . '/Product/cart');
        exit();
    }

    public function updateCart() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $quantity = (int)$_POST['quantity'];

            if (isset($_SESSION['cart'][$id])) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$id]['quantity'] = $quantity;
                } else {
                    unset($_SESSION['cart'][$id]);
                }
            }
            echo json_encode(['status' => 'success']);
            exit();
        }
    }

    public function removeFromCart($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: ' . URLROOT . '/Product/cart');
        exit();
    }

    // --- ĐẶT HÀNG & THANH TOÁN ---

    public function checkout() {
        $categories = $this->categoryModel->getCategories();
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (empty($cart)) {
            header('Location: ' . URLROOT . '/Product');
            exit();
        }
        include 'app/views/product/checkout.php';
    }

    public function processCheckout() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $customer_name = $_POST['customer_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $cart = $_SESSION['cart'] ?? [];

            if (empty($cart)) {
                header('Location: ' . URLROOT . '/Product');
                exit();
            }

            // Lưu đơn hàng
            $order_id = $this->productModel->saveOrder($customer_name, $phone, $address);

            // Lưu chi tiết đơn hàng
            foreach ($cart as $item) {
                $this->productModel->saveOrderDetail($order_id, $item['id'], $item['quantity'], $item['price']);
            }

            unset($_SESSION['cart']);
            header('Location: ' . URLROOT . '/Product/orderConfirmation/' . $order_id);
            exit();
        }
    }

    public function orderConfirmation($id) {
    // Lấy thông tin đơn hàng vừa đặt để hiển thị lời chào cá nhân hóa
    $order = $this->productModel->getOrderById($id);
    include 'app/views/product/order_confirmation.php';
}
    // Trang danh sách lịch sử đơn hàng
public function orderHistory() {
    $orders = $this->productModel->getOrders();
    include 'app/views/product/order_history.php';
}

// Trang chi tiết một đơn hàng sau khi nhấn "Xem"
public function orderDetail($id) {
    $order = $this->productModel->getOrderById($id);
    $details = $this->productModel->getOrderDetails($id);
    if ($order) {
        include 'app/views/product/order_detail_view.php';
    } else {
        echo "Đơn hàng không tồn tại.";
    }
}
}