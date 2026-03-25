<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-5">
                    <h2 class="mb-4 font-weight-bold text-primary">
                        <i class="fas fa-truck mr-2"></i>THÔNG TIN GIAO HÀNG
                    </h2>
                    
                    <form action="<?php echo URLROOT; ?>/Product/processCheckout" method="POST">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Họ và tên người nhận</label>
                            <input type="text" name="customer_name" class="form-control form-control-lg" placeholder="Nhập tên của bạn..." required style="border-radius: 10px;">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Số điện thoại</label>
                                    <input type="text" name="phone" class="form-control form-control-lg" placeholder="090..." required style="border-radius: 10px;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Email (không bắt buộc)</label>
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="ngoc@example.com" style="border-radius: 10px;">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Địa chỉ nhận hàng</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Số nhà, tên đường, phường/xã..." required style="border-radius: 10px;"></textarea>
                        </div>

                        <div class="bg-light p-3 mb-4" style="border-radius: 15px;">
                            <h5 class="font-weight-bold">Phương thức thanh toán</h5>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="cod" name="payment" class="custom-control-input" checked>
                                <label class="custom-control-label" for="cod">Thanh toán khi nhận hàng (COD)</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold py-3" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(37, 117, 252, 0.3);">
                            XÁC NHẬN ĐẶT HÀNG
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>