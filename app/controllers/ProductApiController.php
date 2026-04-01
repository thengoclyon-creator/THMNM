<?php
class ProductApiController {
    private $productModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
        
        // Thiết lập JSON Header
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    }

    // [GET] /ProductApi/index
    public function index() {
        $products = $this->productModel->getAll();
        echo json_encode(["status" => "success", "data" => $products]);
    }

    // [GET] /ProductApi/show/6
    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            echo json_encode(["status" => "success", "data" => $product]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Sản phẩm không tồn tại."]);
        }
    }

    // [POST] /ProductApi/create
    public function create() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->name) && !empty($data->price)) {
            $result = $this->productModel->addProduct(
                $data->name,
                $data->description ?? "",
                $data->price,
                $data->category_id,
                $data->image ?? "" 
            );
            echo json_encode(["status" => "success", "message" => "Thêm thành công!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Thiếu thông tin bắt buộc."]);
        }
    }

    // [PUT] /ProductApi/update/6
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($id) && !empty($data->name)) {
            // 1. Lấy thông tin SP cũ để lấy lại tên ảnh nếu không gửi ảnh mới
            $productOld = $this->productModel->getProductById($id);
            if (!$productOld) {
                echo json_encode(["status" => "error", "message" => "Không tìm thấy sản phẩm."]);
                return;
            }
            
            $currentImage = $productOld->image;

            // 2. Gọi hàm với ĐỦ 6 THAM SỐ (Sửa lỗi Fatal Error của Ngọc)
            $result = $this->productModel->updateProduct(
                $id,
                $data->name,
                $data->description ?? "",
                $data->price,
                $data->category_id,
                $data->image ?? $currentImage 
            );

            if ($result) {
                echo json_encode(["status" => "success", "message" => "Cập nhật thành công cho Ngọc SìTo!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Cập nhật thất bại."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID hoặc Tên không được để trống."]);
        }
    }

    // [DELETE] /ProductApi/delete/6
    public function delete($id) {
        if ($this->productModel->deleteProduct($id)) {
            echo json_encode(["status" => "success", "message" => "Xóa thành công."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Xóa thất bại."]);
        }
    }
}