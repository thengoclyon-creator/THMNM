<?php include 'app/views/shares/header.php'; ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas <?php echo SessionHelper::isAdmin() ? 'fa-tasks' : 'fa-history'; ?> text-primary"></i> 
            <?php echo SessionHelper::isAdmin() ? 'Quản lý tất cả đơn hàng' : 'Lịch sử đặt hàng của bạn'; ?>
        </h2>
    </div>

    <table class="table table-hover shadow-sm bg-white" style="border-radius: 10px; overflow: hidden;">
        <thead class="<?php echo SessionHelper::isAdmin() ? 'thead-light' : 'thead-dark'; ?>">
            <tr>
                <th>Mã ĐH</th>
                <?php if (SessionHelper::isAdmin()): ?>
                    <th>User ID</th> <?php endif; ?>
                <th>Khách hàng</th>
                <th>Điện thoại</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?php echo $order->id; ?></strong></td>
                <?php if (SessionHelper::isAdmin()): ?>
                    <td><span class="badge badge-secondary">User: <?php echo $order->user_id; ?></span></td>
                <?php endif; ?>
                <td><?php echo htmlspecialchars($order->customer_name); ?></td>
                <td><?php echo $order->phone; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                <td class="text-danger font-weight-bold"><?php echo number_format($order->total_amount, 0, ',', '.'); ?> đ</td>
                <td>
                    <a href="/NguyenTheNgoc/Product/orderDetail/<?php echo $order->id; ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> Chi tiết
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'app/views/shares/footer.php'; ?>