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
    }
    .preview-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px;
        border: 3px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 15px;
    }
    .btn-gradient-warning {
        background: linear-gradient(45deg, #f093fb, #f5576c);
        border: none;
        color: white;
        font-weight: 700;
        border-radius: 50px;
        padding: 12px 40px;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
    }
    .btn-gradient-warning:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        color: white;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-glass shadow-lg">
                <h2 class="header-edit text-center mb-4">⚙️ CHỈNH SỬA SIÊU PHẨM</h2>
                
                <form action="/NguyenTheNgoc/Product/update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                    <div class="form-group text-center">
                        <label class="d-block font-weight-bold">Ảnh hiện tại</label>
                        <?php if ($product->image): ?>
                            <img src="/NguyenTheNgoc/public/uploads/<?php echo $product->image; ?>" class="preview-img">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/150" class="preview-img">
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control shadow-sm" value="<?php echo htmlspecialchars($product->name); ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Giá bán mới</label>
                            <input type="number" name="price" class="form-control shadow-sm" value="<?php echo $product->price; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Danh mục</label>
                            <select name="category_id" class="form-control shadow-sm">
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>" <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>>
                                        <?php echo $category->name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Mô tả sản phẩm</label>
                        <textarea name="description" class="form-control shadow-sm" rows="4"><?php echo htmlspecialchars($product->description); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Thay đổi hình ảnh (không chọn sẽ giữ ảnh cũ)</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image_edit" name="image" onchange="updateFileName(this)">
                            <label class="custom-file-label" for="image_edit">Chọn file ảnh mới...</label>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-gradient-warning mr-3">
                            <i class="fas fa-check-circle mr-2"></i> LƯU THAY ĐỔI
                        </button>
                        <a href="/NguyenTheNgoc/Product" class="btn btn-outline-secondary" style="border-radius: 50px; padding: 12px 30px;">
                            Quay lại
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