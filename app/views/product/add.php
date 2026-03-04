<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    .form-glass {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(15px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .header-gradient {
        background: linear-gradient(45deg, #11998e, #38ef7d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
        padding: 12px 15px;
        transition: 0.3s;
    }
    .form-control:focus {
        box-shadow: 0 0 10px rgba(56, 239, 125, 0.3);
        border-color: #38ef7d;
    }
    .btn-gradient-success {
        background: linear-gradient(45deg, #11998e, #38ef7d);
        border: none;
        color: white;
        font-weight: 700;
        border-radius: 50px;
        padding: 12px 40px;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
    }
    .btn-gradient-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(56, 239, 125, 0.6);
        color: white;
    }
    .custom-file-label { border-radius: 12px; padding: 10px; }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-glass animated fadeIn">
                <h2 class="header-gradient text-center mb-4">🚀 THÊM SIÊU PHẨM MỚI</h2>
                
                <form action="/NguyenTheNgoc/Product/save" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-tag mr-2"></i>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" placeholder="Ví dụ: iPhone 15 Pro Max" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold"><i class="fas fa-dollar-sign mr-2"></i>Giá bán (VND)</label>
                            <input type="number" name="price" class="form-control" placeholder="Nhập giá tiền..." required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold"><i class="fas fa-list mr-2"></i>Danh mục</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>"><?php echo $category->name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-edit mr-2"></i>Mô tả ngắn gọn</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Thông số kỹ thuật, bảo hành..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-image mr-2"></i>Hình ảnh đại diện</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" onchange="updateFileName(this)">
                            <label class="custom-file-label" for="image">Chọn ảnh từ máy tính...</label>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-gradient-success mr-3">
                            <i class="fas fa-cloud-upload-alt mr-2"></i> ĐĂNG SẢN PHẨM
                        </button>
                        <a href="/NguyenTheNgoc/Product" class="btn btn-outline-secondary" style="border-radius: 50px; padding: 12px 30px;">
                            Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        var fileName = input.files[0].name;
        input.nextElementSibling.innerText = fileName;
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>