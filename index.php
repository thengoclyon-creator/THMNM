<?php
/**
 * NGỌC SìTo - Entry Point (Router)
 * Hệ thống điều hướng trung tâm
 */

// 1. Khởi tạo Session qua Helper
require_once 'app/helpers/SessionHelper.php';
SessionHelper::init();

// 2. Thiết lập cấu hình và nạp Database
// Giả định file này tạo ra biến $db (ví dụ: $db = new PDO(...))
require_once 'app/config/database.php'; 

if(!defined('URLROOT')) {
    define('URLROOT', 'http://localhost:85/NguyenTheNgoc'); 
}

// 3. Nạp các Model (Cần thiết cho các Controller gọi đến)
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/UserModel.php';

// 4. Nạp các Controller
require_once 'app/controllers/ProductController.php';
require_once 'app/controllers/CategoryController.php';
require_once 'app/controllers/AccountController.php';
require_once 'app/controllers/CartController.php'; 

// 5. Xử lý URL (Ví dụ: NguyenTheNgoc/Product/detail/5)
$url = isset($_GET['url']) ? $_GET['url'] : 'Product/index';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL); 
$url = explode('/', $url);

// 6. Xác định tên Controller
$controllerName = (!empty($url[0])) ? ucfirst(strtolower($url[0])) . 'Controller' : 'ProductController';

// 7. Xác định tên Action (Hàm xử lý)
$action = (isset($url[1]) && !empty($url[1])) ? $url[1] : 'index';

// 8. Lấy các tham số còn lại (Params)
unset($url[0], $url[1]);
$params = $url ? array_values($url) : [];

// 9. Thực thi khởi tạo và gọi hàm
if (class_exists($controllerName)) {
    
    // SỬA LỖI TẠI ĐÂY: 
    // Kiểm tra nếu có biến $db từ file database.php thì truyền vào Controller
    // Nếu không có $db, hệ thống sẽ khởi tạo mặc định không tham số
    if (isset($db)) {
        $controllerObject = new $controllerName($db); 
    } else {
        $controllerObject = new $controllerName(); 
    }

    if (method_exists($controllerObject, $action)) {
        // Gọi hàm và truyền mảng tham số vào
        call_user_func_array([$controllerObject, $action], $params);
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "<div style='text-align:center; margin-top:50px;'>";
        echo "<h1 style='color:red;'>Lỗi 404 - Không tìm thấy chức năng</h1>";
        echo "<p>Hàm <b>$action</b> không tồn tại trong <b>$controllerName</b></p>";
        echo "</div>";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<div style='text-align:center; margin-top:50px;'>";
    echo "<h1 style='color:red;'>Lỗi 404 - Trang không tồn tại</h1>";
    echo "<p>Controller <b>$controllerName</b> chưa được định nghĩa hoặc chưa nạp file.</p>";
    echo "</div>";
}