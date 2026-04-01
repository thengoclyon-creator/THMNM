<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    .form-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(15px);
        border-radius: 25px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .header-edit {
        background: linear-gradient(45deg, #f093fb, #f5576c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-gradient-warning {
        background: linear-gradient(45deg, #f093fb, #f5576c);
        border: none;
        color: white;
        font-weight: 700;
        border-radius: 50px;
        padding: 12px 40px;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
        transition: 0.3s;
    }
    .btn-gradient-warning:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        color: white;
        text-decoration: none;
    }
    .info-badge {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        border: 1px dashed #cbd5e1;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-glass shadow-lg">
                <h2 class="header-edit text-center mb-4">⚙️ CHỈNH SỬA SIÊU PHẨM</h2>
                
                <div class="info-badge text-center">
                    <span class="text-muted">Đang chỉnh sửa sản phẩm ID: </span>
                    <span class="badge badge-dark">#<?php echo $product->id; ?></span>
                </div>
                
                <form action="/NguyenTheNgoc/Product/update" method="POST">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-tag mr-2"></i>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control shadow-sm" style="border-radius: 12px;" value="<?php echo htmlspecialchars($product->name); ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold"><i class="fas fa-dollar-sign mr-2"></i>Giá bán mới</label>
                            <input type="number" name="price" class="form-control shadow-sm" style="border-radius: 12px;" value="<?php echo $product->price; ?>" required min="0">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold"><i class="fas fa-list mr-2"></i>Danh mục</label>
                            <select name="category_id" class="form-control shadow-sm" style="border-radius: 12px;">
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>" <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-edit mr-2"></i>Mô tả sản phẩm</label>
                        <textarea name="description" class="form-control shadow-sm" style="border-radius: 12px;" rows="6"><?php echo htmlspecialchars($product->description); ?></textarea>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-gradient-warning mr-3">
                            <i class="fas fa-check-circle mr-2"></i> CẬP NHẬT DỮ LIỆU
                        </button>
                        <a href="/NguyenTheNgoc/Product/index" class="btn btn-outline-secondary" style="border-radius: 50px; padding: 12px 30px;">
                            Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>