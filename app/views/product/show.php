<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/NguyenTheNgoc/Product/index">Danh sách</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chi tiết sản phẩm</li>
      </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Thông tin chi tiết sản phẩm</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 text-center">
                    <?php if (!empty($product->image)): ?>
                        <img src="/NguyenTheNgoc/public/uploads/<?php echo $product->image; ?>" 
                             alt="Product Image" class="img-fluid rounded border shadow-sm" style="max-height: 400px;">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/350x350?text=No+Image+Found" 
                             alt="No Image" class="img-fluid rounded border shadow-sm">
                    <?php endif; ?>
                </div>

                <div class="col-md-7">
                    <h2 class="display-5 text-primary"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="text-muted small">Mã sản phẩm: #<?php echo $product->id; ?></p>
                    
                    <h4 class="text-danger mt-3 font-weight-bold">
                        Giá bán: <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                    </h4>

                    <div class="mt-4">
                        <h5>Mô tả sản phẩm:</h5>
                        <div class="text-justify border p-3 bg-light rounded" style="min-height: 150px;">
                            <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer d-flex justify-content-end bg-white">
            <a href="/NguyenTheNgoc/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning mr-2">
                <i class="fas fa-edit"></i> Chỉnh sửa sản phẩm
            </a>
            
            <a href="/NguyenTheNgoc/Product/index" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>