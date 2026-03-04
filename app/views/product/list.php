<?php include 'app/views/shares/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-color: #2575fc;
        --accent-color: #ff4757;
        --light-bg: #f4f7f6;
        --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
        --hover-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    body {
        background-color: var(--light-bg) !important;
        font-family: 'Open Sans', sans-serif;
    }
    <?php if (isset($_GET['query'])): ?>
    <div class="container mt-4">
        <div class="alert alert-white shadow-sm d-flex justify-content-between align-items-center" style="border-radius: 15px; border-left: 5px solid var(--primary-color);">
            <div>
                <i class="fas fa-search mr-2 text-primary"></i> 
                Kết quả tìm kiếm cho: <strong>"<?php echo htmlspecialchars($_GET['query']); ?>"</strong>
            </div>
            <span class="badge badge-pill badge-primary"><?php echo count($products); ?> sản phẩm</span>
        </div>
    </div>
<?php endif; ?>
    /* 1. HERO BANNER - TẠO ẤN TƯỢNG ĐẦU TIÊN */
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

    /* 2. THANH PHÂN LOẠI (CATEGORY NAV) */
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
        border: 1px solid transparent;
    }

    .btn-category:hover, .btn-category.active {
        background: #ebf4ff;
        color: var(--primary-color) !important;
        border-color: #bee3f8;
    }

    /* 3. PRODUCT CARD - CHUẨN E-COMMERCE */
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
        height: 250px;
        background: #fff;
        border-radius: 15px 15px 0 0;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: 0.5s;
    }

    .product-card:hover .product-image { transform: scale(1.1); }

    .discount-label {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--accent-color);
        color: white;
        font-size: 12px;
        font-weight: bold;
        padding: 4px 10px;
        border-radius: 5px;
        z-index: 5;
    }

    .price-text {
        color: var(--accent-color);
        font-weight: 800;
        font-size: 1.3rem;
        margin: 10px 0;
    }

    .product-name {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        color: #2d3436;
        height: 48px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* 4. HÀNH ĐỘNG (BUTTONS) */
    .btn-buy-now {
        background: var(--primary-color);
        color: white !important;
        width: 100%;
        border-radius: 10px;
        font-weight: 700;
        padding: 10px;
        margin-top: 15px;
        border: none;
        transition: 0.3s;
    }

    .btn-buy-now:hover { opacity: 0.9; box-shadow: 0 5px 15px rgba(37, 117, 252, 0.3); }

    .admin-controls {
        display: flex;
        gap: 5px;
        margin-top: 10px;
    }

    .btn-mini {
        flex: 1;
        font-size: 12px;
        padding: 5px;
        border-radius: 8px;
        text-align: center;
        color: white !important;
        text-decoration: none !important;
    }
</style>

<div class="container py-5">
    
    <div class="hero-banner d-flex align-items-center">
        <div class="col-md-7">
            <span class="badge-promotion mb-2 d-inline-block">Khuyến mãi cực hời - Giảm đến 40%</span>
            <h1 class="display-4">NGỌC SìTo - ĐIỆN MÁY GIÁ KHO</h1>
            <p class="lead">Hàng chính hãng, bảo hành 2 năm, lỗi là đổi mới trong 30 ngày.</p>
            <a href="/NguyenTheNgoc/Product/add" class="btn btn-light font-weight-bold px-4 py-2 mt-2" style="border-radius: 10px;">
                <i class="fas fa-plus mr-2"></i>Đăng bán sản phẩm
            </a>
        </div>
        <div class="col-md-5 d-none d-md-block text-right">
            <i class="fas fa-laptop-code fa-10x" style="opacity: 0.2;"></i>
        </div>
    </div>

    <div class="filter-section">
        <div class="d-flex align-items-center">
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
        <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="card product-card h-100 p-2">
                    <span class="discount-label">Mới</span>
                    
                    <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="image-box">
                        <img src="/NguyenTheNgoc/public/uploads/<?php echo $product->image ?: 'no-image.png'; ?>" class="product-image" alt="Product">
                    </a>

                    <div class="card-body p-2 mt-2">
                        <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="product-name text-decoration-none">
                            <?php echo htmlspecialchars($product->name); ?>
                        </a>
                        
                        <div class="price-text">
                            <?php echo number_format($product->price, 0, ',', '.'); ?> <small>đ</small>
                        </div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <small class="text-warning mr-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></small>
                            <small class="text-muted">(12)</small>
                        </div>

                        <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="btn btn-buy-now">
                             Xem chi tiết
                        </a>

                        <div class="admin-controls">
                            <a href="/NguyenTheNgoc/Product/edit/<?php echo $product->id; ?>" class="btn-mini bg-warning" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/NguyenTheNgoc/Product/delete/<?php echo $product->id; ?>" class="btn-mini bg-danger" onclick="return confirm('Xóa sản phẩm này?')" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>