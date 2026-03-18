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
    .form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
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
        <div class="col-md-6">
            <div class="form-glass shadow-lg">
                <h2 class="header-edit text-center mb-4">⚙️ CHỈNH SỬA DANH MỤC</h2>
                
                <form action="<?php echo URLROOT; ?>/Category/update" method="POST">
                    <input type="hidden" name="id" value="<?php echo $category->id; ?>">

                    <div class="form-group">
                        <label class="font-weight-bold">Tên danh mục</label>
                        <input type="text" name="name" class="form-control shadow-sm" 
                               value="<?php echo htmlspecialchars($category->name); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Mô tả</label>
                        <textarea name="description" class="form-control shadow-sm" rows="4"><?php echo htmlspecialchars($category->description); ?></textarea>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-gradient-warning mr-3">
                            <i class="fas fa-save mr-2"></i> LƯU THAY ĐỔI
                        </button>
                        <a href="<?php echo URLROOT; ?>/Category" class="btn btn-outline-secondary" style="border-radius: 50px; padding: 12px 30px;">
                            Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>