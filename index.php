<?php
/**
 * NGỌC SìTo - Entry Point (Router)
 * Hệ thống điều hướng trung tâm (Hỗ trợ Web & RESTful API)
 */

// 1. Khởi tạo Session qua Helper
require_once 'app/helpers/SessionHelper.php';
SessionHelper::init();

// 2. Thiết lập cấu hình và nạp Database
require_once 'app/config/database.php'; 

if(!defined('URLROOT')) {
    define('URLROOT', 'http://localhost:85/NguyenTheNgoc'); 
}

// 3. Nạp các Model
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/UserModel.php';

// 4. Nạp các Controller Giao diện (Web)
require_once 'app/controllers/ProductController.php';
require_once 'app/controllers/CategoryController.php';
require_once 'app/controllers/AccountController.php';
require_once 'app/controllers/CartController.php'; 

// --- BỔ SUNG: Nạp các Controller API ---
require_once 'app/controllers/ProductApiController.php';
require_once 'app/controllers/CategoryApiController.php';

// 5. Xử lý URL
$url = isset($_GET['url']) ? $_GET['url'] : 'Product/index';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL); 
$url = explode('/', $url);

// 6. Xác định tên Controller
// Ví dụ: url là "ProductApi/index" -> $controllerName = "ProductApiController"
$controllerName = (!empty($url[0])) ? ucfirst($url[0]) . 'Controller' : 'ProductController';

// 7. Xác định tên Action (Hàm xử lý)
$action = (isset($url[1]) && !empty($url[1])) ? $url[1] : 'index';

// 8. Lấy các tham số còn lại (Params)
unset($url[0], $url[1]);
$params = $url ? array_values($url) : [];

// 9. Thực thi khởi tạo và gọi hàm
if (class_exists($controllerName)) {
    
    // Khởi tạo Object Controller
    // Vì các Controller API của Ngọc cần biến $db để làm việc với Model
    if (isset($db)) {
        $controllerObject = new $controllerName($db); 
    } else {
        $controllerObject = new $controllerName(); 
    }

    if (method_exists($controllerObject, $action)) {
        // Gọi hàm và truyền mảng tham số vào
        call_user_func_array([$controllerObject, $action], $params);
    } else {
        // Nếu là yêu cầu API mà lỗi thì nên trả về JSON thay vì HTML
        if (strpos($controllerName, 'Api') !== false) {
            header("Content-Type: application/json");
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "API Action '$action' not found"]);
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "<div style='text-align:center; margin-top:50px;'>";
            echo "<h1 style='color:red;'>Lỗi 404 - Không tìm thấy chức năng</h1>";
            echo "</div>";
        }
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<div style='text-align:center; margin-top:50px;'>";
    echo "<h1 style='color:red;'>Lỗi 404 - Trang không tồn tại</h1>";
    echo "</div>";
}