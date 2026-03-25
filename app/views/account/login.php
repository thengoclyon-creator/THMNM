<?php include __DIR__ . '/../shares/header.php'; ?>

<div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 0;">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 450px; border-radius: 20px; overflow: hidden;">
        
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(45deg, #6a11cb, #2575fc);">
            <h3 class="font-weight-bold mb-0">ĐĂNG NHẬP</h3>
            <p class="small mb-0 opacity-75">Chào mừng bạn trở lại với Ngọc SìTo</p>
        </div>

        <div class="card-body p-5">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger small py-2 text-center" style="border-radius: 10px;">
                    <i class="fas fa-exclamation-circle mr-1"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div class="alert alert-success small py-2 text-center" style="border-radius: 10px;">
                    <i class="fas fa-check-circle mr-1"></i> Đăng ký thành công! Mời đăng nhập.
                </div>
            <?php endif; ?>

            <form action="/NguyenTheNgoc/Account/processLogin" method="POST">
                <div class="form-group mb-4">
                    <label class="small font-weight-bold text-muted">Tên tài khoản</label>
                    <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-user text-primary"></i></span>
                        </div>
                        <input type="text" name="username" class="form-control bg-light border-0" placeholder="Nhập username..." required>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="small font-weight-bold text-muted">Mật khẩu</label>
                    <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-primary"></i></span>
                        </div>
                        <input type="password" name="password" class="form-control bg-light border-0" placeholder="********" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-3 font-weight-bold shadow-sm" style="border-radius: 12px; background: linear-gradient(to right, #2575fc, #6a11cb); border: none; transition: 0.3s;">
                    VÀO CỬA HÀNG <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>

        <div class="card-footer bg-white border-0 text-center pb-4">
            <p class="text-muted small">Chưa có tài khoản? <a href="/NguyenTheNgoc/Account/register" class="text-primary font-weight-bold">Đăng ký ngay</a></p>
            <a href="/NguyenTheNgoc/Product" class="text-muted small"><i class="fas fa-home mr-1"></i> Quay lại trang chủ</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>