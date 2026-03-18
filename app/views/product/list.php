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

    /* 1. HERO BANNER */
    .hero-banner {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        border-radius: 20px;
        padding: 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(37, 117, 252, 0.3);
    }
    
    .hero-banner h1 { font-family: 'Montserrat', sans-serif; font-weight: 800; }
    .hero-banner .badge-promotion { background: var(--accent-color); padding: 5px 15px; border-radius: 50px; font-size: 14px; }

    /* 2. FILTER SECTION */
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

    .btn-category:hover, .btn-category.active {
        background: #ebf4ff;
        color: var(--primary-color) !important;
    }

    /* 3. PRODUCT CARD */
    .product-card {
        background: white;
        border-radius: 15px;
        border: none !important;
        box-shadow: var(--card-shadow);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }

    .image-box {
        position: relative;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .product-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .price-text {
        color: var(--accent-color);
        font-weight: 800;
        font-size: 1.2rem;
    }

    .product-name {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        color: #2d3436;
        height: 45px;
        overflow: hidden;
    }

    /* 4. BUTTONS */
    .btn-action-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 15px;
    }

    .btn-add-cart {
        background: var(--success-color);
        color: white !important;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px;
        text-align: center;
        text-decoration: none !important;
        transition: 0.3s;
    }

    .btn-view-detail {
        background: var(--primary-color);
        color: white !important;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px;
        text-align: center;
        text-decoration: none !important;
    }

    .admin-controls {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 10px;
        border-top: 1px solid #eee;
        padding-top: 10px;
    }
</style>

<div class="container py-5">

    <?php if (isset($_GET['query'])): ?>
        <div class="alert alert-white shadow-sm d-flex justify-content-between align-items-center mb-4" style="border-radius: 15px; border-left: 5px solid var(--primary-color);">
            <div>
                <i class="fas fa-search mr-2 text-primary"></i> 
                Kết quả cho: <strong>"<?php echo htmlspecialchars($_GET['query']); ?>"</strong>
            </div>
            <span class="badge badge-pill badge-primary"><?php echo count($products); ?> sản phẩm</span>
        </div>
    <?php endif; ?>
    
    <div class="hero-banner d-flex align-items-center">
        <div class="col-md-8">
            <span class="badge-promotion mb-2 d-inline-block">Khuyến mãi cực hời - Giảm đến 40%</span>
            <h1 class="display-4">NGỌC SìTo - ĐIỆN MÁY GIÁ KHO</h1>
            <p class="lead">Hàng chính hãng, bảo hành 2 năm, lỗi là đổi mới trong 30 ngày.</p>
            
            <div class="mt-3">
                <a href="/NguyenTheNgoc/Product/add" class="btn btn-light font-weight-bold px-4 py-2 mr-2" style="border-radius: 10px;">
                    <i class="fas fa-plus mr-2"></i>Đăng bán sản phẩm
                </a>
                
                <a href="/NguyenTheNgoc/Category" class="btn btn-outline-light font-weight-bold px-4 py-2" style="border-radius: 10px; border-width: 2px;">
                    <i class="fas fa-list mr-2"></i>Quản lý danh mục
                </a>
            </div>
        </div>
    </div>

    <div class="filter-section">
        <div class="d-flex align-items-center overflow-auto">
            <span class="font-weight-bold mr-3 text-muted"><i class="fas fa-filter mr-1"></i> Danh mục:</span>
            <a href="/NguyenTheNgoc/Product" class="btn-category active">Tất cả</a>
            <?php if(isset($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="/NguyenTheNgoc/Product/category/<?php echo $category->id; ?>" class="btn-category">
                        <?php echo htmlspecialchars($category->name); ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-muted d-none d-lg-block">
            Hiển thị <b><?php echo count($products); ?></b> sản phẩm
        </div>
    </div>

    <div class="row">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Chưa có sản phẩm nào trong danh mục này.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="col-lg-3 col-md-4 col-6 mb-4">
                    <div class="card product-card h-100 p-3">
                        <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="image-box">
                            <img src="/NguyenTheNgoc/public/uploads/<?php echo !empty($product->image) ? $product->image : 'no-image.png'; ?>" class="product-image" alt="Product">
                        </a>

                        <div class="card-body p-0 mt-3">
                            <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="product-name text-decoration-none d-block">
                                <?php echo htmlspecialchars($product->name); ?>
                            </a>
                            
                            <div class="price-text mt-2">
                                <?php echo number_format($product->price, 0, ',', '.'); ?> <small>đ</small>
                            </div>
                            
                            <div class="btn-action-group">
                                <a href="/NguyenTheNgoc/Product/addToCart/<?php echo $product->id; ?>" class="btn-add-cart">
                                    <i class="fas fa-cart-plus mr-1"></i> Thêm vào giỏ
                                </a>
                                
                                <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="btn-view-detail">
                                    Xem chi tiết
                                </a>
                            </div>

                            <div class="admin-controls">
                                <a href="/NguyenTheNgoc/Product/edit/<?php echo $product->id; ?>" class="text-warning mr-2" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/NguyenTheNgoc/Product/delete/<?php echo $product->id; ?>" class="text-danger" onclick="return confirm('Xóa sản phẩm này?')" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>