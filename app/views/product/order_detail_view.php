<?php include 'app/views/shares/header.php'; ?>
<div class="container mt-5">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-header bg-primary text-white p-4" style="border-radius: 15px 15px 0 0;">
            <h3 class="mb-0">Chi tiết đơn hàng #<?php echo $order->id; ?></h3>
        </div>
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5><i class="fas fa-user text-muted"></i> Thông tin khách hàng</h5>
                    <p class="mb-1"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order->customer_name); ?></p>
                    <p class="mb-1"><strong>Số điện thoại:</strong> <?php echo $order->phone; ?></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order->address); ?></p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="text-muted">Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></p>
                </div>
            </div>

            <table class="table">
                <thead class="bg-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($orderItems as $item):
                        $subtotal = $item->price * $item->quantity;
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item->name); ?></td>
                        <td><img src="/NguyenTheNgoc/public/uploads/<?php echo $item->image; ?>" width="50"></td>
                        <td><?php echo number_format($item->price, 0, ',', '.'); ?> đ</td>
                        <td><?php echo $item->quantity; ?></td>
                        <td class="font-weight-bold text-danger"><?php echo number_format($subtotal, 0, ',', '.'); ?> đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right"><h4>Tổng cộng:</h4></td>
                        <td><h4 class="text-danger"><?php echo number_format($total, 0, ',', '.'); ?> đ</h4></td>
                    </tr>
                </tfoot>
            </table>
            <div class="mt-4">
                <a href="/NguyenTheNgoc/Product/orderHistory" class="btn btn-secondary">Quay lại lịch sử</a>
                <button onclick="window.print()" class="btn btn-outline-primary"><i class="fas fa-print"></i> In đơn hàng</button>
            </div>
        </div>
    </div>
</div>
<?php include 'app/views/shares/footer.php'; ?>