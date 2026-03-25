<?php
class UserModel {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * 1. Đăng ký tài khoản mới
     * Mặc định role sẽ là 'user'. Admin sẽ được set thủ công trong DB hoặc qua trang quản lý.
     */
    public function register($username, $password) {
        // Mã hóa mật khẩu bằng thuật toán BCRYPT để bảo mật tuyệt đối
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Thêm cột role với giá trị mặc định là 'user'
        $query = "INSERT INTO " . $this->table_name . " (username, password, role) VALUES (:username, :password, 'user')";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            // Log lỗi nếu cần thiết
            return false;
        }
        return false;
    }

    /**
     * 2. Kiểm tra Đăng nhập
     * Trả về đối tượng User đầy đủ (bao gồm cả role) nếu thành công
     */
    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Lấy dữ liệu dưới dạng Object để đồng bộ với SessionHelper
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        // password_verify sẽ tự động so sánh mật khẩu nhập vào với chuỗi hash trong DB
        if ($user && password_verify($password, $user->password)) {
            return $user; 
        }
        return false;
    }

    /**
     * 3. Kiểm tra xem username đã tồn tại chưa
     */
    public function isUsernameExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * 4. Lấy thông tin user theo ID (Dùng khi cần hiển thị Profile)
     */
    public function getUserById($id) {
        $query = "SELECT id, username, role, created_at FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}