<?php
// 1. Khởi tạo session để dùng Giỏ hàng
session_start();

// 2. Nhúng các file cấu hình và Model/Controller cần thiết
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';

// QUAN TRỌNG: Phải nạp cả 2 Controller này thì hệ thống mới hiểu class tồn tại
require_once 'app/controllers/ProductController.php';
require_once 'app/controllers/CategoryController.php';

// 3. Xử lý URL
$url = isset($_GET['url']) ? filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL) : '';
$urlParts = explode('/', $url);

// 4. THIẾT LẬP ROUTE MẶC ĐỊNH
$controllerName = 'ProductController'; 
$action = 'index';
$params = [];

if (!empty($urlParts[0])) {
    // Chuyển ký tự đầu thành chữ hoa (ví dụ: category -> Category)
    $requestedController = ucfirst(strtolower($urlParts[0]));
    
    // Xử lý riêng cho đường dẫn "Cart" nếu bạn muốn dùng ProductController
    if ($requestedController == 'Cart') {
        $controllerName = 'ProductController';
        $action = 'cart'; 
    } else {
        // Tự động ghép tên: Category + Controller = CategoryController
        $controllerName = $requestedController . 'Controller';
        $action = (isset($urlParts[1]) && $urlParts[1] != '') ? $urlParts[1] : 'index';
    }
}

// Lấy các tham số còn lại sau Action (ví dụ: id)
$params = array_slice($urlParts, 2);

// 5. THỰC THI
if (class_exists($controllerName)) {
    $controllerObject = new $controllerName();
    
    if (method_exists($controllerObject, $action)) {
        // Sử dụng call_user_func_array để truyền mảng params vào function
        call_user_func_array([$controllerObject, $action], $params);
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "<h1 style='color:red;'>404 - Không tìm thấy chức năng: $action trong $controllerName</h1>";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1 style='color:red;'>404 - Hệ thống không tìm thấy Controller: $controllerName</h1>";
    echo "<p>Vui lòng kiểm tra file app/controllers/$controllerName.php đã được tạo chưa.</p>";
}