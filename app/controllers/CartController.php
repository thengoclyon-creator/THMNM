<?php
class CartController {
    private $productModel;
    private $db;

    public function __construct($db) {
        if ($db === null) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối Database']);
            exit;
        }
        $this->db = $db;
        if (class_exists('ProductModel')) {
            $this->productModel = new ProductModel($db);
        }
    }

    // Hiển thị trang giỏ hàng
    public function index() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/cart/index.php';
    }

    // 1. Thêm vào giỏ hàng (Xử lý AJAX)
    public function add($id) {
        // Xóa output đệm để đảm bảo JSON sạch
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập để mua hàng!']);
                exit;
            }
        
            $userId = $_SESSION['user_id'];
            $productId = $id;
        
            $query = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$userId, $productId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC); // Đổi sang mảng
        
            if ($item) {
                $newQty = $item['quantity'] + 1;
                $updateQuery = "UPDATE cart SET quantity = ? WHERE id = ?";
                $this->db->prepare($updateQuery)->execute([$newQty, $item['id']]);
            } else {
                $insertQuery = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
                $this->db->prepare($insertQuery)->execute([$userId, $productId]);
            }
        
            $this->syncSessionCart($userId);
        
            $totalCount = 0;
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $cartItem) {
                    $totalCount += $cartItem['quantity'];
                }
            }
        
            echo json_encode(['status' => 'success', 'count' => $totalCount]);
            exit;
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    // 2. Cập nhật số lượng
    public function update($id, $action) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /NguyenTheNgoc/Account/login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $query = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($item) {
            $newQty = ($action === 'increase') ? $item['quantity'] + 1 : $item['quantity'] - 1;

            if ($newQty <= 0) {
                $deleteQuery = "DELETE FROM cart WHERE id = ?";
                $this->db->prepare($deleteQuery)->execute([$item['id']]);
            } else {
                $updateQuery = "UPDATE cart SET quantity = ? WHERE id = ?";
                $this->db->prepare($updateQuery)->execute([$newQty, $item['id']]);
            }
        }
        
        $this->syncSessionCart($userId);
        header('Location: /NguyenTheNgoc/Cart');
        exit;
    }

    // 3. Xóa sản phẩm
    public function remove($id) {
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
            $this->db->prepare($query)->execute([$userId, $id]);
        }
        $this->syncSessionCart($_SESSION['user_id']);
        header('Location: /NguyenTheNgoc/Cart');
        exit;
    }

    // 4. Thanh toán
    // 4. Thanh toán
    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /NguyenTheNgoc/Account/login");
            exit;
        }

        // Kiểm tra phương thức POST và giỏ hàng không trống
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
            if (!class_exists('OrderModel')) {
                require_once 'app/models/OrderModel.php';
            }
            
            $orderModel = new OrderModel($this->db);
            $userId = $_SESSION['user_id'];
            
            // ĐỊNH NGHĨA BIẾN $cart (Sửa lỗi Warning dòng 133)
            $cart = $_SESSION['cart'];
            
            $total = 0;
            foreach($cart as $item) { 
                $total += $item['price'] * $item['quantity']; 
            }
            
            // Gọi hàm tạo đơn hàng (Hàm này đã bao gồm lưu chi tiết sản phẩm)
            $orderId = $orderModel->createOrder(
                $userId, 
                $_POST['customer_name'], 
                $_POST['phone'], 
                $_POST['address'], 
                $total,
                $cart // Truyền biến $cart vào đây
            );

            if ($orderId) {
                // XÓA ĐOẠN GỌI createOrderDetail CŨ (Sửa lỗi Fatal error dòng 143)
                // Vì hàm createOrder ở Model mình gửi lúc nãy đã tự lưu chi tiết rồi.
                
                // Xóa giỏ hàng trong Database của User
                $deleteCart = "DELETE FROM cart WHERE user_id = ?";
                $this->db->prepare($deleteCart)->execute([$userId]);
                
                // Xóa giỏ hàng trong Session
                unset($_SESSION['cart']);
                
                // Chuyển hướng đến trang thông báo thành công
                header("Location: /NguyenTheNgoc/Product/orderConfirmation/" . $orderId);
                exit();
            }
        }
        // Nếu có lỗi hoặc giỏ hàng trống, quay lại trang giỏ hàng
        header("Location: /NguyenTheNgoc/Cart");
    }

    private function syncSessionCart($userId) {
        $query = "SELECT c.product_id, c.quantity, p.name, p.price, p.image 
                  FROM cart c 
                  JOIN product p ON c.product_id = p.id 
                  WHERE c.user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        // CỰC KỲ QUAN TRỌNG: Dùng FETCH_ASSOC để trả về mảng
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $_SESSION['cart'] = [];
        foreach ($items as $item) {
            $_SESSION['cart'][$item['product_id']] = $item;
        }
    }
}