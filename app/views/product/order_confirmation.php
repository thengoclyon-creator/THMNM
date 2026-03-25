<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5 text-center">
    <div class="card shadow-lg border-0 p-5" style="border-radius: 20px; background-color: #fff;">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-5x text-success"></i>
        </div>
        
        <h1 class="display-4 font-weight-bold" style="color: #2d3436;">Đặt hàng thành công!</h1>
        <p class="lead text-muted">Cảm ơn <strong><?php echo htmlspecialchars($order->name ?? 'bạn'); ?></strong> đã tin tưởng Ngọc SìTo.</p>
        
        <div class="alert alert-info d-inline-block px-4 shadow-sm" style="border-radius: 10px; border: none;">
            Mã đơn hàng của bạn là: <strong class="text-danger">#<?php echo $order->id ?? ''; ?></strong>
        </div>

        <div class="mt-5 d-flex justify-content-center gap-3" style="gap: 15px;">
            <a href="/NguyenTheNgoc/Product/orderDetail/<?php echo $order->id ?? ''; ?>" class="btn btn-primary btn-lg px-4 shadow-sm" style="border-radius: 12px; font-weight: 600;">
                <i class="fas fa-file-invoice mr-2"></i> Xem chi tiết
            </a>

            <a href="/NguyenTheNgoc/Product/orderHistory" class="btn btn-outline-dark btn-lg px-4" style="border-radius: 12px; font-weight: 600;">
                <i class="fas fa-history mr-2"></i> Lịch sử mua hàng
            </a>
        </div>

        <div class="mt-4">
            <hr class="my-4" style="width: 50%; margin: auto;">
            <a href="/NguyenTheNgoc/Product" class="text-primary text-decoration-none font-weight-bold">
                <i class="fas fa-arrow-left mr-1"></i> Tiếp tục mua sắm sản phẩm khác
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>