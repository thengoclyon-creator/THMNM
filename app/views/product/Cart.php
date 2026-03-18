<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4 font-weight-bold text-primary"><i class="fas fa-shopping-basket mr-2"></i>GIỎ HÀNG</h2>
    
    <?php if (empty($cart)): ?>
        <div class="text-center py-5 shadow-sm bg-white" style="border-radius: 20px;">
            <i class="fas fa-cart-plus fa-5x text-muted mb-3"></i>
            <p class="lead">Giỏ hàng trống. Quay lại sắm đồ thôi Ngọc ơi!</p>
            <a href="<?php echo URLROOT; ?>/Product" class="btn btn-primary px-5" style="border-radius: 50px;">TIẾP TỤC MUA SẮM</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0" style="border-radius: 20px;">
                    <div class="card-body">
                        <table class="table align-middle">
                            <thead class="text-muted">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th style="width: 150px;">Số lượng</th>
                                    <th>Tổng cộng</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grandTotal = 0;
                                foreach ($cart as $id => $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $grandTotal += $subtotal;
                                ?>
                                <tr id="row-<?php echo $id; ?>" class="product-item">
                                    <td class="d-flex align-items-center">
                                        <img src="<?php echo URLROOT; ?>/public/uploads/<?php echo $item['image']; ?>" width="60" class="rounded mr-3">
                                        <div>
                                            <div class="font-weight-bold"><?php echo $item['name']; ?></div>
                                        </div>
                                    </td>
                                    <td><span class="unit-price"><?php echo number_format($item['price'], 0, ',', '.'); ?></span> đ</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 110px;">
                                            <div class="input-group-prepend">
                                                <button class="btn btn-outline-secondary btn-minus" type="button" data-id="<?php echo $id; ?>">-</button>
                                            </div>
                                            <input type="text" class="form-control text-center qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary btn-plus" type="button" data-id="<?php echo $id; ?>">+</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-primary font-weight-bold">
                                        <span class="item-subtotal"><?php echo number_format($subtotal, 0, ',', '.'); ?></span> đ
                                    </td>
                                    <td>
                                        <a href="<?php echo URLROOT; ?>/Product/removeFromCart/<?php echo $id; ?>" class="text-danger" onclick="return confirm('Xóa món này nhé?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 p-4" style="border-radius: 20px; background: #fff;">
                    <h4 class="font-weight-bold mb-4">Tổng đơn hàng</h4>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="h5 font-weight-bold text-primary"><span id="grand-total"><?php echo number_format($grandTotal, 0, ',', '.'); ?></span> đ</span>
                    </div>
                    <hr>
                    <a href="<?php echo URLROOT; ?>/Product/checkout" class="btn btn-success btn-block py-3 font-weight-bold" style="border-radius: 15px;">
                        THANH TOÁN NGAY
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function updateCart(id, qty, row) {
        $.ajax({
            url: '<?php echo URLROOT; ?>/Product/updateCart',
            method: 'POST',
            data: { id: id, quantity: qty },
            success: function(response) {
                // Tính lại tiền cho dòng đó
                let price = parseInt(row.find('.unit-price').text().replace(/\./g, ''));
                let newSubtotal = price * qty;
                row.find('.item-subtotal').text(newSubtotal.toLocaleString('vi-VN'));
                
                // Tính lại tổng tiền cả giỏ
                let grandTotal = 0;
                $('.item-subtotal').each(function() {
                    grandTotal += parseInt($(this).text().replace(/\./g, ''));
                });
                $('#grand-total').text(grandTotal.toLocaleString('vi-VN'));
            }
        });
    }

    $('.btn-plus').click(function() {
        let row = $(this).closest('tr');
        let input = row.find('.qty-input');
        let qty = parseInt(input.val()) + 1;
        input.val(qty);
        updateCart($(this).data('id'), qty, row);
    });

    $('.btn-minus').click(function() {
        let row = $(this).closest('tr');
        let input = row.find('.qty-input');
        let qty = parseInt(input.val()) - 1;
        if (qty >= 1) {
            input.val(qty);
            updateCart($(this).data('id'), qty, row);
        }
    });
});
</script>