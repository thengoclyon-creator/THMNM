<?php
class OrderModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Tạo đơn hàng mới và lưu chi tiết sản phẩm
     * $cart: Truyền từ Session (dạng mảng ASSOC)
     */
    public function createOrder($userId, $name, $phone, $address, $total, $cart) {
        try {
            $this->db->beginTransaction();

            // 1. Lưu thông tin chung vào bảng orders
            // Nếu bạn chưa chạy lệnh SQL ALTER TABLE, hãy đảm bảo bảng có cột created_at
            $query = "INSERT INTO orders (user_id, customer_name, phone, address, total_amount, created_at) 
                      VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$userId, $name, $phone, $address, $total]);
            
            $orderId = $this->db->lastInsertId();

            // 2. Lưu chi tiết từng sản phẩm vào bảng order_details
            foreach ($cart as $item) {
                $queryItem = "INSERT INTO order_details (order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)";
                $stmtItem = $this->db->prepare($queryItem);
                
                // Kiểm tra khóa 'product_id' hoặc 'id' tùy theo cấu trúc session của Ngọc
                $productId = isset($item['product_id']) ? $item['product_id'] : $item['id'];
                
                $stmtItem->execute([
                    $orderId, 
                    $productId, 
                    $item['price'], 
                    $item['quantity']
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Lỗi OrderModel::createOrder: " . $e->getMessage());
            return false;
        }
    }

    // Lấy thông tin chung của 1 đơn hàng (Dùng cho trang Chi tiết)
    public function getOrderById($id) {
        $query = "SELECT * FROM orders WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy danh sách sản phẩm trong hóa đơn (Sửa bảng 'product' cho khớp DB của bạn)
    public function getOrderItems($orderId) {
        $query = "SELECT od.*, p.name, p.image 
                  FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy lịch sử đơn hàng của 1 User cụ thể
    public function getOrdersByUser($userId) {
        $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy toàn bộ đơn hàng (Dùng cho Admin)
    public function getAllOrders() {
        $query = "SELECT * FROM orders ORDER BY id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}