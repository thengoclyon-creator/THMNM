<?php include 'app/views/shares/header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4"><i class="fas fa-history text-primary"></i> Lịch sử đặt hàng</h2>
    <table class="table table-hover shadow-sm bg-white" style="border-radius: 10px; overflow: hidden;">
        <thead class="thead-dark">
            <tr>
                <th>Mã ĐH</th>
                <th>Khách hàng</th>
                <th>Điện thoại</th>
                <th>Ngày đặt</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?php echo $order->id; ?></strong></td>
                <td><?php echo htmlspecialchars($order->customer_name); ?></td>
                <td><?php echo $order->phone; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                <td>
                    <a href="/NguyenTheNgoc/Product/orderDetail/<?php echo $order->id; ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> Xem chi tiết
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'app/views/shares/footer.php'; ?>