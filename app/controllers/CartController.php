<?php
class CartController {
    private $productModel;

    public function __construct($db) {
        if ($db === null) {
            die("Lỗi: Kết nối Database không thể truyền vào CartController.");
        }
        $this->productModel = new ProductModel($db);
    }

    public function index() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/cart/index.php';
    }

    public function add($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]->quantity++;
            } else {
                $product->quantity = 1;
                $_SESSION['cart'][$id] = $product;
            }
        }
        // Thêm xong thì vào thẳng giỏ hàng để xem luôn cho tiện
        header('Location: ' . URLROOT . '/Cart');
        exit();
    }

    // --- HÀM CẬP NHẬT SỐ LƯỢNG (TĂNG/GIẢM) ---
    public function update($id, $action) {
        if (isset($_SESSION['cart'][$id])) {
            if ($action === 'increase') {
                $_SESSION['cart'][$id]->quantity++;
            } elseif ($action === 'decrease') {
                $_SESSION['cart'][$id]->quantity--;
                // Nếu giảm xuống 0 thì xóa sản phẩm đó luôn
                if ($_SESSION['cart'][$id]->quantity <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header('Location: ' . URLROOT . '/Cart');
        exit();
    }

    // --- HÀM XÓA SẢN PHẨM ---
    public function remove($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: ' . URLROOT . '/Cart');
        exit();
    }
}