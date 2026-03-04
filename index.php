<?php
// Nhúng các file cấu hình và Controller cần thiết
require_once 'app/config/database.php';
require_once 'app/controllers/ProductController.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';

// Lấy tham số url từ file .htaccess (Ví dụ: Product/show/5)
$url = isset($_GET['url']) ? $_GET['url'] : 'Product/index';
$url = rtrim($url, '/');
$url = explode('/', $url);

// Xác định tên Controller (Mặc định là ProductController)
$controllerName = (isset($url[0]) && $url[0] != '') ? ucfirst($url[0]) . 'Controller' : 'ProductController';

// Xác định phương thức (Action) và ID (nếu có)
$action = isset($url[1]) ? $url[1] : 'index';
$id = isset($url[2]) ? $url[2] : null;

// Kiểm tra sự tồn tại của Class và Method để thực thi
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    
    if (method_exists($controller, $action)) {
        // Thực thi action và truyền ID vào (áp dụng cho show, edit, delete)
        $controller->$action($id);
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "Chức năng (Action) <strong>$action</strong> không tồn tại!";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "Trang (Controller) <strong>$controllerName</strong> không tồn tại!";
}