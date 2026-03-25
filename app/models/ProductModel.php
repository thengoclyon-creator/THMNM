<?php
if (!class_exists('ProductModel')) {
    class ProductModel {
        private $conn;
        private $table_name = "product"; // Đảm bảo dùng số ít theo DB của bạn

        public function __construct($db) {
            $this->conn = $db;
        }

        // --- TRUY VẤN SẢN PHẨM ---

        // Lấy tất cả sản phẩm (thường dùng cho Admin)
        public function getAll() {
            $query = "SELECT p.*, c.name as category_name 
                      FROM " . $this->table_name . " p 
                      LEFT JOIN category c ON p.category_id = c.id 
                      ORDER BY p.id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        public function getProducts() {
            return $this->getAll();
        }

        public function getProductsByCategory($category_id) {
            $query = "SELECT p.*, c.name as category_name 
                      FROM " . $this->table_name . " p 
                      LEFT JOIN category c ON p.category_id = c.id
                      WHERE p.category_id = :category_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        // Hàm lấy chi tiết 1 sản phẩm
        public function getById($id) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        }

        public function getProductById($id) {
            return $this->getById($id);
        }

        public function searchProducts($keyword) {
            $query = "SELECT p.*, c.name as category_name 
                      FROM " . $this->table_name . " p 
                      LEFT JOIN category c ON p.category_id = c.id
                      WHERE p.name LIKE :keyword OR p.description LIKE :keyword";
            $stmt = $this->conn->prepare($query);
            $searchTerm = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $searchTerm);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        // --- QUẢN LÝ SẢN PHẨM (CRUD) ---

        public function addProduct($name, $description, $price, $category_id, $image) {
            $query = "INSERT INTO " . $this->table_name . " (name, description, price, category_id, image) 
                      VALUES (:name, :description, :price, :category_id, :image)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':name' => htmlspecialchars(strip_tags($name)),
                ':description' => htmlspecialchars(strip_tags($description)),
                ':price' => $price,
                ':category_id' => $category_id,
                ':image' => $image
            ]);
        }

        public function updateProduct($id, $name, $description, $price, $category_id, $image) {
            $query = "UPDATE " . $this->table_name . " 
                      SET name=:name, description=:description, price=:price, category_id=:category_id, image=:image 
                      WHERE id=:id";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':id' => $id,
                ':name' => htmlspecialchars(strip_tags($name)),
                ':description' => htmlspecialchars(strip_tags($description)),
                ':price' => $price,
                ':category_id' => $category_id,
                ':image' => $image
            ]);
        }

        public function deleteProduct($id) {
            $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }

        // --- QUẢN LÝ ĐƠN HÀNG (Sửa bảng product số ít) ---

        public function saveOrder($name, $phone, $address) {
            $query = "INSERT INTO orders (customer_name, phone, address, created_at) 
                      VALUES (:name, :phone, :address, NOW())";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':name' => $name, ':phone' => $phone, ':address' => $address]);
            return $this->conn->lastInsertId();
        }

        public function saveOrderDetail($order_id, $product_id, $quantity, $price) {
            $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':order_id' => $order_id, 
                ':product_id' => $product_id, 
                ':quantity' => $quantity, 
                ':price' => $price
            ]);
        }

        public function getOrderDetails($order_id) {
            $query = "SELECT od.*, p.name, p.image 
                      FROM order_details od 
                      JOIN product p ON od.product_id = p.id 
                      WHERE od.order_id = :order_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':order_id', $order_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }
        
        // Các hàm bổ trợ đơn hàng khác
        public function getOrders() {
            $query = "SELECT * FROM orders ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        public function getOrderById($id) {
            $query = "SELECT * FROM orders WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        }
    }
}