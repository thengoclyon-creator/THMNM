<?php
if (!class_exists('CategoryModel')) {
    class CategoryModel {
        private $conn;
        private $table_name = "category";

        public function __construct($db) {
            $this->conn = $db;
        }

        // Lấy danh sách danh mục (Mới nhất hiện lên đầu)
        public function getCategories() {
            $query = "SELECT id, name, description FROM " . $this->table_name . " ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        // Lấy chi tiết một danh mục
        public function getCategoryById($id) {
            $query = "SELECT id, name, description FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        }

        // Thêm danh mục mới (Có lọc mã độc XSS)
        public function addCategory($name, $description) {
            $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':name' => htmlspecialchars(strip_tags($name)),
                ':description' => htmlspecialchars(strip_tags($description))
            ]);
        }

        // Cập nhật danh mục
        public function updateCategory($id, $name, $description) {
            $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':id' => $id,
                ':name' => htmlspecialchars(strip_tags($name)),
                ':description' => htmlspecialchars(strip_tags($description))
            ]);
        }

        // Xóa danh mục (Có kiểm tra ràng buộc sản phẩm)
        public function deleteCategory($id) {
            // Bước 1: Kiểm tra xem có sản phẩm nào thuộc danh mục này không
            $checkQuery = "SELECT COUNT(*) FROM product WHERE category_id = :id";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':id', $id);
            $checkStmt->execute();
            
            if ($checkStmt->fetchColumn() > 0) {
                return false; // Trả về false nếu còn sản phẩm, không cho xóa bừa bãi
            }

            // Bước 2: Nếu an toàn thì mới xóa
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }
    }
}