<?php include 'app/views/shares/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-color: #2575fc;
        --accent-color: #ff4757;
        --success-color: #2ecc71;
        --light-bg: #f4f7f6;
        --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
        --hover-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    body {
        background-color: var(--light-bg) !important;
        font-family: 'Open Sans', sans-serif;
    }

    /* Admin Action Bar */
    .admin-action-bar {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        border-left: 6px solid var(--primary-color);
        box-shadow: var(--card-shadow);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .hero-banner {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        border-radius: 20px;
        padding: 40px;
        color: white;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(37, 117, 252, 0.3);
    }
    
    .hero-banner h1 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

    .filter-section {
        background: white;
        padding: 15px 25px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        box-shadow: var(--card-shadow);
    }

    .btn-category {
        padding: 8px 20px;
        border-radius: 10px;
        color: #64748b !important;
        font-weight: 600;
        text-decoration: none !important;
        transition: 0.3s;
    }

    .btn-category.active {
        background: #ebf4ff;
        color: var(--primary-color) !important;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        border: none !important;
        box-shadow: var(--card-shadow);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .product-card:hover { transform: translateY(-8px); box-shadow: var(--hover-shadow); }

    .product-info-header {
        background: #f8fafc;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #cbd5e1;
    }

    .price-text {
        color: var(--accent-color);
        font-weight: 800;
        font-size: 1.2rem;
    }

    .product-name {
        font-weight: 700;
        height: 50px;
        overflow: hidden;
        color: #2d3436;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .admin-quick-links {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 5;
    }
</style>

<div class="container py-5">
    
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
    <div class="admin-action-bar">
        <div>
            <h4 class="mb-0 text-primary font-weight-bold">Bảng quản trị</h4>
            <p class="mb-0 text-muted small">Chào Ngọc, quản lý hệ thống .</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/NguyenTheNgoc/Category/add" class="btn btn-outline-primary mr-2">
                <i class="fas fa-folder-plus"></i> Thêm danh mục
            </a>
            <a href="/NguyenTheNgoc/Product/add" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Thêm sản phẩm
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="hero-banner d-flex align-items-center row mx-0">
        <div class="col-md-7">
            <h1 class="display-4">NGỌC SìTo</h1>
            <p class="lead">ĐIỆN MÁY GIÁ KHO - HỆ THỐNG RESTFUL API</p>
        </div>
    </div>

    <div class="filter-section flex-wrap">
        <div class="d-flex align-items-center flex-wrap">
            <span class="font-weight-bold mr-3 text-muted">Danh mục:</span>
            <a href="/NguyenTheNgoc/Product" class="btn-category <?php echo !isset($id) ? 'active' : ''; ?>">Tất cả</a>
            <?php if(isset($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="/NguyenTheNgoc/Product/category/<?php echo $category->id; ?>" 
                       class="btn-category <?php echo (isset($id) && $id == $category->id) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($category->name); ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-muted">Tổng số: <b><?php echo count($products); ?></b></div>
    </div>

    <div class="row">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Không tìm thấy sản phẩm nào trong hệ thống.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
    <div class="col-lg-3 col-md-4 col-6 mb-4">
        <div class="card product-card h-100">
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <div class="admin-quick-links">
                <a href="/NguyenTheNgoc/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-warning shadow-sm"><i class="fas fa-edit"></i></a>
                <a href="/NguyenTheNgoc/Product/delete/<?php echo $product->id; ?>" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Xóa?')"><i class="fas fa-trash"></i></a>
            </div>
            <?php endif; ?>

            <div class="product-image-container text-center p-2" style="height: 180px; overflow: hidden; background: #fff; display: flex; align-items: center; justify-content: center;">
                <?php if (!empty($product->image)): ?>
                    <img src="/NguyenTheNgoc/public/assets/images/<?php echo $product->image; ?>" 
                         class="img-fluid" 
                         alt="<?php echo htmlspecialchars($product->name); ?>"
                         style="max-height: 100%; object-fit: contain;"
                         onerror="this.src='/NguyenTheNgoc/public/assets/images/galaxy.jpg'">
                <?php else: ?>
                    <div class="product-info-header w-100 h-100">
                        <i class="fas fa-box-open fa-3x"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-body p-3 d-flex flex-column">
                <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="product-name text-decoration-none mb-2">
                    <?php echo htmlspecialchars($product->name); ?>
                </a>
                
                <div class="text-muted small mb-2">
                    ID: #<?php echo $product->id; ?>
                </div>

                <div class="price-text mb-3"><?php echo number_format($product->price, 0, ',', '.'); ?> đ</div>
                
                <div class="d-flex mt-auto">
                    <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="btn btn-primary btn-sm flex-grow-1 mr-2" style="border-radius: 8px;">Xem chi tiết</a>
                    <button class="btn btn-success btn-sm ajax-add-to-cart" data-id="<?php echo $product->id; ?>" style="border-radius: 8px;">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.ajax-add-to-cart', function(e) {
        const targetUrl = '/NguyenTheNgoc/Cart/add/' + $(this).data('id');
        let $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: targetUrl,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Đã thêm sản phẩm vào giỏ hàng của Ngọc!');
                    if($('.cart-badge').length) $('.cart-badge').text(response.count);
                } else {
                    alert(response.message);
                }
            },
            error: function() { alert('Lỗi kết nối Server!'); },
            complete: function() { $btn.prop('disabled', false).html('<i class="fas fa-cart-plus"></i>'); }
        });
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>