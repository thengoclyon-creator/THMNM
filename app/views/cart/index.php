<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <h2 class="font-weight-bold mb-4"><i class="fas fa-shopping-cart text-primary"></i> Giỏ hàng</h2>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5 shadow-sm bg-white" style="border-radius: 15px;">
            <i class="fas fa-cart-arrow-down fa-4x text-muted mb-3"></i>
            <p class="lead text-muted">Giỏ hàng của bạn đang trống.</p>
            <a href="/NguyenTheNgoc/Product" class="btn btn-primary px-5" style="border-radius: 10px;">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <form action="/NguyenTheNgoc/Cart/checkout" method="POST">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; overflow: hidden;">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="p-3">Sản phẩm</th>
                                    <th class="text-center p-3">Giá</th>
                                    <th class="text-center p-3">Số lượng</th>
                                    <th class="text-right p-3">Tổng</th>
                                    <th class="p-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalAmount = 0;
                                foreach ($cart as $id => $item): 
                                    // ÉP KIỂU ĐỂ TRÁNH LỖI stdClass
                                    $itemArr = (array)$item;
                                    
                                    $price = $itemArr['price'] ?? 0;
                                    $quantity = $itemArr['quantity'] ?? 0;
                                    $name = $itemArr['name'] ?? 'Sản phẩm không tên';
                                    $image = $itemArr['image'] ?? 'no-image.png';
                                    
                                    $subtotal = $price * $quantity;
                                    $totalAmount += $subtotal;
                                ?>
                                <tr>
                                    <td class="p-3">
                                        <div class="d-flex align-items-center">
                                            <img src="/NguyenTheNgoc/public/uploads/<?php echo $image; ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" 
                                                 class="mr-3 border shadow-sm">
                                            <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($name); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center p-3 text-muted">
                                        <?php echo number_format($price, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="text-center p-3">
                                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                            <a href="/NguyenTheNgoc/Cart/update/<?php echo $id; ?>/decrease" class="btn btn-sm btn-white border">-</a>
                                            <span class="btn btn-sm btn-white border disabled text-dark"><strong><?php echo $quantity; ?></strong></span>
                                            <a href="/NguyenTheNgoc/Cart/update/<?php echo $id; ?>/increase" class="btn btn-sm btn-white border">+</a>
                                        </div>
                                    </td>
                                    <td class="text-right p-3 font-weight-bold text-primary">
                                        <?php echo number_format($subtotal, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="text-center p-3">
                                        <a href="/NguyenTheNgoc/Cart/remove/<?php echo $id; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           style="border-radius: 8px;"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
                        <h5 class="mb-4 font-weight-bold"><i class="fas fa-truck mr-2 text-primary"></i>Thông tin nhận hàng</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Tên người nhận</label>
                                <input type="text" name="customer_name" class="form-control" style="border-radius: 8px;" placeholder="Nhập họ và tên" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" style="border-radius: 8px;" placeholder="Nhập số điện thoại" required>
                            </div>
                            <div class="col-12">
                                <label class="small font-weight-bold">Địa chỉ giao hàng</label>
                                <input type="text" name="address" class="form-control" style="border-radius: 8px;" placeholder="Địa chỉ cụ thể" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 sticky-top" style="border-radius: 15px; top: 20px;">
                        <h5 class="mb-4 font-weight-bold text-uppercase">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span>Phí vận chuyển:</span>
                            <span class="text-success">Miễn phí</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="h5 mb-0 font-weight-bold">Tổng cộng:</span>
                            <span class="h4 mb-0 text-danger font-weight-bold"><?php echo number_format($totalAmount, 0, ',', '.'); ?>đ</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm" style="border-radius: 12px; font-weight: 700;">
                            TIẾN HÀNH THANH TOÁN
                        </button>
                        <a href="/NguyenTheNgoc/Product" class="btn btn-link btn-block text-muted mt-2">Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>