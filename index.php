<?php
/**
 * NGỌC SìTo - Entry Point (Router)
 */

// 1. Khởi tạo Session
require_once 'app/helpers/SessionHelper.php';
SessionHelper::init();

// 2. Thiết lập cấu hình và KHỞI TẠO BIẾN $db
require_once 'app/config/database.php'; 
// Lưu ý: Đảm bảo trong file app/config/database.php bạn đã có dòng: $db = new PDO(...) 
// hoặc kết nối tương đương.

if(!defined('URLROOT')) {
    define('URLROOT', '/NguyenTheNgoc');
}

// 3. Nạp các Model
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/UserModel.php';

// 4. Nạp các Controller
require_once 'app/controllers/ProductController.php';
require_once 'app/controllers/AccountController.php';
require_once 'app/controllers/CartController.php'; 

// 5. Xử lý URL
$url = isset($_GET['url']) ? $_GET['url'] : 'Product/index';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL); 
$url = explode('/', $url);

// 6. Xác định tên Controller
$controllerName = (!empty($url[0])) ? ucfirst($url[0]) . 'Controller' : 'ProductController';

// 7. Xác định tên Action
$action = (isset($url[1]) && !empty($url[1])) ? $url[1] : 'index';

// 8. Lấy Params
unset($url[0], $url[1]);
$params = $url ? array_values($url) : [];

// 9. Thực thi với việc truyền $db trực tiếp (Cách an toàn nhất)
if (class_exists($controllerName)) {
    // Truyền biến $db vào thẳng Constructor để tránh dùng 'global' bị lỗi null
    $controller = new $controllerName($db); 

    if (method_exists($controller, $action)) {
        call_user_func_array([$controller, $action], $params);
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "<h1>Lỗi 404 - Không tìm thấy chức năng $action</h1>";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>Lỗi 404 - Trang $controllerName không tồn tại</h1>";
}