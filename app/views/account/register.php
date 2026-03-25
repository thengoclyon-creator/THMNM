<?php include 'app/views/shares/header.php'; ?>

<div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 0;">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 450px; border-radius: 20px; overflow: hidden;">
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(45deg, #f093fb, #f5576c);">
            <h3 class="font-weight-bold mb-0">TẠO TÀI KHOẢN</h3>
            <p class="small mb-0 opacity-75">Gia nhập cộng đồng săn deal cùng Ngọc</p>
        </div>
        <div class="card-body p-5">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger small py-2"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="/NguyenTheNgoc/Account/processRegister" method="POST">
                <div class="form-group mb-3">
                    <label class="small font-weight-bold text-muted">Tên tài khoản</label>
                    <input type="text" name="username" class="form-control bg-light border-0 py-4" placeholder="Ví dụ: thengoc123" required style="border-radius: 10px;">
                </div>

                <div class="form-group mb-3">
                    <label class="small font-weight-bold text-muted">Mật khẩu</label>
                    <input type="password" name="password" class="form-control bg-light border-0 py-4" placeholder="Tối thiểu 6 ký tự" required style="border-radius: 10px;">
                </div>

                <div class="form-group mb-4">
                    <label class="small font-weight-bold text-muted">Xác nhận mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-bold form-control bg-light border-0 py-4" placeholder="Nhập lại mật khẩu" required style="border-radius: 10px;">
                </div>

                <button type="submit" class="btn btn-danger btn-block py-3 font-weight-bold shadow-sm" style="border-radius: 12px; background: #f5576c; border: none;">
                    ĐĂNG KÝ NGAY
                </button>
            </form>
        </div>
        <div class="card-footer bg-white border-0 text-center pb-4">
            <p class="text-muted small">Đã có tài khoản? <a href="/NguyenTheNgoc/Account/login" class="text-danger font-weight-bold">Đăng nhập</a></p>
        </div>
    </div>
</div>