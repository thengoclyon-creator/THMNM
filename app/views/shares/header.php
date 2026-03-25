<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siêu Thị Điện Máy - Ngọc Sìto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2575fc;
            --secondary-color: #6a11cb;
            --dark-text: #1e293b;
        }
        body { font-family: 'Roboto', sans-serif; }
        .top-bar { background: #f8fafc; font-size: 13px; padding: 5px 0; border-bottom: 1px solid #e2e8f0; color: #64748b; }
        .main-header { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(20px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 10px 0; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 800; background: linear-gradient(45deg, var(--secondary-color), var(--primary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.7rem; }
        .search-container { position: relative; flex-grow: 1; max-width: 500px; margin: 0 30px; }
        .search-box { width: 100%; border-radius: 10px; border: 2px solid #edf2f7; padding: 8px 15px 8px 40px; background: #f1f5f9; transition: 0.3s; }
        .search-box:focus { outline: none; border-color: var(--primary-color); background: #fff; box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.1); }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .nav-link { font-weight: 600; color: var(--dark-text) !important; border-radius: 8px; transition: 0.2s; }
        .nav-link:hover { background: rgba(37, 117, 252, 0.05); color: var(--primary-color) !important; }
        .header-icon { font-size: 1.2rem; color: var(--dark-text); position: relative; padding: 10px; cursor: pointer; transition: 0.3s; text-decoration: none !important; }
        .cart-badge { position: absolute; top: 2px; right: 0; background: #ef4444; color: white; font-size: 10px; font-weight: bold; padding: 2px 5px; border-radius: 50%; border: 2px solid #fff; }
        .btn-auth { background: var(--primary-color); color: white !important; border-radius: 10px; padding: 8px 20px !important; box-shadow: 0 4px 10px rgba(37, 117, 252, 0.2); }
    </style>
</head>
<body>

<div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="fas fa-phone-alt mr-2"></i> Hotline: 1900 8888 
            <span class="ml-3"><i class="fas fa-map-marker-alt mr-2"></i> Ho Chi Minh City, VN</span>
        </div>
        <div>
            <a href="/NguyenTheNgoc/Product/orderHistory" class="text-muted mr-3">Kiểm tra đơn hàng</a>
            <a href="#" class="text-muted">Trợ giúp</a>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light main-header sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/NguyenTheNgoc/Product">
            <i class="fas fa-bolt mr-1"></i>NGỌC SìTo
        </a>

        <div class="search-container d-none d-md-block">
            <i class="fas fa-search search-icon"></i>
            <form action="/NguyenTheNgoc/Product/search" method="GET">
                <input class="form-control search-box" type="search" name="keyword" placeholder="Săn Deal hời, tìm Ngọc Sìto ngay...">
            </form>
        </div>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catDropdown" data-toggle="dropdown">Danh mục</a>
                    <div class="dropdown-menu border-0 shadow-sm" style="border-radius: 10px;">
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <a class="dropdown-item" href="/NguyenTheNgoc/Product/category/<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </li>

                <li class="nav-item"><a class="nav-link" href="/NguyenTheNgoc/Product">Cửa hàng</a></li>
                
                <li class="nav-item">
                    <a href="/NguyenTheNgoc/Cart" class="header-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-badge">
                            <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item dropdown ml-lg-2">
                    <?php if (SessionHelper::isLoggedIn()): ?>
                        <a class="nav-link btn-auth dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown">
                            <i class="fas fa-user-circle mr-1"></i> <?php echo SessionHelper::getUserName(); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg mt-3" style="border-radius: 12px;">
                            <a class="dropdown-item py-2" href="#"><i class="fas fa-user-edit mr-2 text-muted"></i> Hồ sơ</a>
                            <a class="dropdown-item py-2" href="/NguyenTheNgoc/Product/orderHistory"><i class="fas fa-history mr-2 text-muted"></i> Đơn hàng</a>
                            
                            <?php if (SessionHelper::isAdmin()): ?>
                                <a class="dropdown-item py-2 text-primary" href="/NguyenTheNgoc/Product/admin"><i class="fas fa-user-shield mr-2"></i> Quản trị</a>
                            <?php endif; ?>
                            
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-danger" href="/NguyenTheNgoc/Account/logout">
                                <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                            </a>
                        </div>
                    <?php else: ?>
                        <a class="nav-link btn-auth" href="/NguyenTheNgoc/Account/login">
                            <i class="fas fa-sign-in-alt mr-1"></i> Đăng nhập
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>