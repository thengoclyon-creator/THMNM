<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <h2 class="font-weight-bold mb-4"><i class="fas fa-shopping-cart mr-2 text-primary"></i>Giỏ hàng của bạn</h2>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5 shadow-sm bg-white" style="border-radius: 20px;">
            <i class="fas fa-cart-arrow-down fa-5x text-muted mb-3"></i>
            <p class="lead">Giỏ hàng đang trống rỗng!</p>
            <a href="/NguyenTheNgoc/Product" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
                Quay lại mua sắm ngay
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 p-4">Sản phẩm</th>
                                    <th class="border-0 p-4 text-center">Giá</th>
                                    <th class="border-0 p-4 text-center">Số lượng</th>
                                    <th class="border-0 p-4 text-right">Tổng</th>
                                    <th class="border-0 p-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalAmount = 0;
                                foreach ($cart as $id => $item): 
                                    $subtotal = $item->price * $item->quantity;
                                    $totalAmount += $subtotal;
                                ?>
                                <tr>
                                    <td class="p-4 align-middle">
                                        <div class="d-flex align-items-center">
                                            <img src="/NguyenTheNgoc/public/uploads/<?php echo !empty($item->image) ? $item->image : 'no-image.png'; ?>" 
                                                 style="width: 60px; height: 60px; object-fit: contain;" class="mr-3">
                                            <div>
                                                <h6 class="font-weight-bold mb-0"><?php echo htmlspecialchars($item->name); ?></h6>
                                                <small class="text-muted">Mã: #<?php echo $item->id; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle text-center text-danger font-weight-bold">
                                        <?php echo number_format($item->price, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="p-4 align-middle text-center">
                                        <div class="d-inline-flex align-items-center border rounded shadow-sm">
                                            <a href="/NguyenTheNgoc/Cart/update/<?php echo $id; ?>/decrease" 
                                               class="btn btn-sm btn-light px-2" style="border-radius: 0;">-</a>
                                            
                                            <span class="px-3 font-weight-bold"><?php echo $item->quantity; ?></span>
                                            
                                            <a href="/NguyenTheNgoc/Cart/update/<?php echo $id; ?>/increase" 
                                               class="btn btn-sm btn-light px-2" style="border-radius: 0;">+</a>
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle text-right font-weight-bold">
                                        <?php echo number_format($subtotal, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="p-4 align-middle text-center">
                                        <a href="/NguyenTheNgoc/Cart/remove/<?php echo $id; ?>" 
                                           class="text-danger" onclick="return confirm('Ngọc có chắc muốn xóa không?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/NguyenTheNgoc/Product" class="text-primary font-weight-bold">
                        <i class="fas fa-chevron-left mr-1"></i> Tiếp tục mua thêm
                    </a>
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                    <h5 class="font-weight-bold mb-4">Tóm tắt đơn hàng</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <span class="font-weight-bold text-dark"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Vận chuyển:</span>
                        <span class="text-success font-weight-bold">Miễn phí</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 font-weight-bold">Tổng cộng:</span>
                        <span class="h5 font-weight-bold text-danger"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                    </div>
                    
                    <button class="btn btn-primary btn-block py-3 font-weight-bold" style="border-radius: 12px;">
                        THANH TOÁN NGAY
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>