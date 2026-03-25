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
        height: 220px;
        background: #fff;
        border-radius: 15px 15px 0 0;
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: 0.5s;
    }

    .product-card:hover .product-image { transform: scale(1.08); }

    .discount-label {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--accent-color);
        color: white;
        font-size: 11px;
        font-weight: bold;
        padding: 3px 8px;
        border-radius: 5px;
        z-index: 5;
    }

    .price-text {
        color: var(--accent-color);
        font-weight: 800;
        font-size: 1.2rem;
        margin: 5px 0;
    }

    .product-name {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        color: #2d3436;
        height: 45px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* 4. BUTTONS */
    .btn-buy-now {
        background: var(--primary-color);
        color: white !important;
        width: 100%;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px;
        margin-top: 10px;
        border: none;
        transition: 0.3s;
        text-align: center;
        display: block;
        text-decoration: none !important;
    }

    .btn-buy-now:hover { background: #1a5ed8; }

    .admin-controls {
        display: flex;
        gap: 8px;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed #eee;
    }

    .btn-mini {
        flex: 1;
        font-size: 13px;
        padding: 6px;
        border-radius: 8px;
        text-align: center;
        color: white !important;
        text-decoration: none !important;
        transition: 0.2s;
    }
    
    .btn-mini:hover { opacity: 0.8; transform: scale(1.05); }
</style>

<div class="container py-5">
    
    <?php if (isset($_GET['query'])): ?>
        <div class="alert alert-white shadow-sm d-flex justify-content-between align-items-center mb-4" style="border-radius: 15px; border-left: 5px solid var(--primary-color); background: white;">
            <div>
                <i class="fas fa-search mr-2 text-primary"></i> 
                Kết quả cho: <strong>"<?php echo htmlspecialchars($_GET['query']); ?>"</strong>
            </div>
            <span class="badge badge-pill badge-primary"><?php echo count($products); ?> sản phẩm</span>
        </div>
    <?php endif; ?>

    <div class="hero-banner d-flex align-items-center row mx-0">
        <div class="col-md-7">
            <span class="badge-promotion mb-2 d-inline-block">Khuyến mãi cực hời - Giảm đến 40%</span>
            <h1 class="display-4">NGỌC SìTo</h1>
            <p class="lead">ĐIỆN MÁY GIÁ KHO - LỖI LÀ ĐỔI MỚI</p>
            
            <?php if (SessionHelper::isAdmin()): ?>
                <a href="/NguyenTheNgoc/Product/add" class="btn btn-light font-weight-bold px-4 py-2 mt-2" style="border-radius: 10px; color: var(--primary-color);">
                    <i class="fas fa-plus mr-2"></i>Đăng bán sản phẩm
                </a>
            <?php endif; ?>
        </div>
        <div class="col-md-5 d-none d-md-block text-right">
            <i class="fas fa-shopping-basket fa-10x" style="opacity: 0.15;"></i>
        </div>
    </div>

    <div class="filter-section flex-wrap">
        <div class="d-flex align-items-center flex-wrap mb-2 mb-md-0">
            <span class="font-weight-bold mr-3 text-muted"><i class="fas fa-filter mr-1"></i> Danh mục:</span>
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
        <div class="text-muted">
            Hiển thị <b><?php echo count($products); ?></b> sản phẩm
        </div>
    </div>

    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="card product-card h-100 p-2">
                    <span class="discount-label">Mới</span>
                    
                    <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="image-box">
                        <img src="/NguyenTheNgoc/public/uploads/<?php echo !empty($product->image) ? $product->image : 'no-image.png'; ?>" 
                             class="product-image" alt="<?php echo htmlspecialchars($product->name); ?>">
                    </a>

                    <div class="card-body p-2 mt-2 d-flex flex-column">
                        <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="product-name text-decoration-none">
                            <?php echo htmlspecialchars($product->name); ?>
                        </a>
                        
                        <div class="price-text">
                            <?php echo number_format($product->price, 0, ',', '.'); ?> <small>đ</small>
                        </div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <small class="text-warning mr-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></small>
                            <small class="text-muted" style="font-size: 11px;">(12)</small>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="/NguyenTheNgoc/Product/show/<?php echo $product->id; ?>" class="btn btn-buy-now mt-auto flex-fill">
                                Chi tiết
                            </a>
                            
                            <?php if (SessionHelper::isLoggedIn() && !SessionHelper::isAdmin()): ?>
                                <a href="/NguyenTheNgoc/Cart/add/<?php echo $product->id; ?>" class="btn btn-buy-now mt-auto ml-2" style="width: 50px; background: #2ecc71;">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <?php if (SessionHelper::isAdmin()): ?>
                            <div class="admin-controls">
                                <a href="/NguyenTheNgoc/Product/edit/<?php echo $product->id; ?>" class="btn-mini bg-warning" title="Sửa">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <a href="/NguyenTheNgoc/Product/delete/<?php echo $product->id; ?>" 
                                   class="btn-mini bg-danger" 
                                   onclick="return confirm('Ngọc chắc chắn muốn xóa sản phẩm này không?')" 
                                   title="Xóa">
                                    <i class="fas fa-trash"></i> Xóa
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>