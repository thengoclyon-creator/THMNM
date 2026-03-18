<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    .form-glass {
        background: rgba(255, 255, 255, 0.9);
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
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-glass animated fadeIn">
                <h2 class="header-gradient text-center mb-4">📂 THÊM DANH MỤC MỚI</h2>
                
                <form action="<?php echo URLROOT; ?>/Category/save" method="POST">
                    
                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-folder-open mr-2"></i>Tên danh mục</label>
                        <input type="text" name="name" class="form-control" placeholder="Ví dụ: Laptop, Điện thoại..." required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold"><i class="fas fa-align-left mr-2"></i>Mô tả ngắn</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Mô tả về nhóm sản phẩm này..."></textarea>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-gradient-success mr-3">
                            <i class="fas fa-plus-circle mr-2"></i> TẠO DANH MỤC
                        </button>
                        <a href="<?php echo URLROOT; ?>/Category" class="btn btn-outline-secondary" style="border-radius: 50px; padding: 12px 30px;">
                            Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>