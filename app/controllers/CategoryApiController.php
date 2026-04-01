<?php
class CategoryApiController {
    private $categoryModel;
    private $db;

    public function __construct() {
        // Khởi tạo kết nối Database
        $database = new Database();
        $this->db = $database->getConnection();
        
        // Nạp Model (Đảm bảo file CategoryModel.php của bạn đã sẵn sàng)
        require_once 'app/models/CategoryModel.php';
        $this->categoryModel = new CategoryModel($this->db);
        
        // Cấu hình Header cho RESTful API
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    }

    // 1. GET: Lấy toàn bộ danh mục
    // URL: /NguyenTheNgoc/CategoryApi/index
    public function index() {
        // Giả sử CategoryModel của bạn có hàm getCategories() hoặc getAll()
        $categories = $this->categoryModel->getCategories(); 
        
        if ($categories) {
            echo json_encode([
                "status" => "success",
                "data" => $categories
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Không tìm thấy danh mục nào."]);
        }
    }

    // 2. GET: Lấy chi tiết 1 danh mục
    // URL: /NguyenTheNgoc/CategoryApi/show/1
    public function show($id) {
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            echo json_encode(["status" => "success", "data" => $category]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Danh mục không tồn tại."]);
        }
    }

    // 3. POST: Thêm danh mục mới
    // URL: /NguyenTheNgoc/CategoryApi/create
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->name)) {
            $result = $this->categoryModel->addCategory(
                $data->name,
                $data->description ?? ""
            );

            if ($result) {
                http_response_code(201);
                echo json_encode(["status" => "success", "message" => "Thêm danh mục thành công."]);
            } else {
                echo json_encode(["status" => "error", "message" => "Lỗi khi thêm danh mục."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thiếu tên danh mục."]);
        }
    }

    // 4. PUT: Cập nhật danh mục
    // URL: /NguyenTheNgoc/CategoryApi/update/1
    public function update($id) {
        // Đọc dữ liệu JSON gửi từ jQuery
        $data = json_decode(file_get_contents("php://input"));
    
        if (!empty($id) && !empty($data->name)) {
            $result = $this->categoryModel->updateCategory($id, $data->name, $data->description ?? "");
            if ($result) {
                echo json_encode(["status" => "success", "message" => "Cập nhật danh mục thành công!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Cập nhật thất bại."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Tên danh mục không được để trống."]);
        }
    }

    // 5. DELETE: Xóa danh mục
    // URL: /NguyenTheNgoc/CategoryApi/delete/1
    public function delete($id) {
        if (!empty($id)) {
            // Lưu ý: Cần kiểm tra xem danh mục có sản phẩm không trước khi xóa (tùy logic của Ngọc)
            if ($this->categoryModel->deleteCategory($id)) {
                echo json_encode(["status" => "success", "message" => "Xóa danh mục thành công."]);
            } else {
                echo json_encode(["status" => "error", "message" => "Không thể xóa danh mục."]);
            }
        }
    }
}