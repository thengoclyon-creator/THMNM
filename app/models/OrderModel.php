<?php
class OrderModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Lưu thông tin chung của đơn hàng
    public function createOrder($userId, $customerName, $phone, $address, $total) {
        $query = "INSERT INTO orders (user_id, name, phone, address, total_amount, status, created_at) 
                  VALUES (?, ?, ?, ?, ?, 'Pending', NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $customerName, $phone, $address, $total]);
        return $this->db->lastInsertId();
    }

    // Lưu chi tiết từng sản phẩm trong đơn hàng
    public function createOrderDetail($orderId, $productId, $quantity, $price) {
        $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                  VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$orderId, $productId, $quantity, $price]);
    }

    // Lấy thông tin 1 đơn hàng cụ thể
    public function getOrderById($id) {
        $query = "SELECT * FROM orders WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy danh sách sản phẩm của 1 đơn hàng
    public function getOrderDetails($orderId) {
        $query = "SELECT od.*, p.name, p.image 
                  FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Dành cho Khách hàng: Chỉ lấy đơn hàng của họ
    public function getOrdersByUser($userId) {
        $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Dành cho Admin: Lấy tất cả đơn hàng hệ thống
    public function getAllOrders() {
        $query = "SELECT * FROM orders ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}