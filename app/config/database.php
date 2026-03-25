<?php
// ĐỊNH NGHĨA URL GỐC - Ngọc kiểm tra lại Port 85 xem có đúng với Laragon của bạn không nhé
if (!defined('URLROOT')) {
    define('URLROOT', 'http://localhost:85/NguyenTheNgoc');
}

class Database {
    private $host = "localhost";
    private $db_name = "my_store";
    private $username = "root";
    private $password = ""; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Sử dụng $this-> để truy cập thuộc tính class
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", 
                $this->username, 
                $this->password
            );
            
            // Thiết lập chế độ báo lỗi để dễ debug
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
            
        } catch(PDOException $exception) {
            echo "Lỗi kết nối Database: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// Khởi tạo kết nối ngay để các Controller (Cart, Product, Category) dùng chung biến $db
$database = new Database();
$db = $database->getConnection(); 
?>