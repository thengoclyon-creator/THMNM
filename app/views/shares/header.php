<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siêu Thị Điện Máy - Ngọc Sìto</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2575fc;
            --secondary-color: #6a11cb;
            --dark-text: #1e293b;
        }
        body { font-family: 'Roboto', sans-serif; background-color: #fcfcfc; }
        .top-bar { background: #f8fafc; font-size: 13px; padding: 5px 0; border-bottom: 1px solid #e2e8f0; color: #64748b; }
        .main-header { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(20px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 10px 0; z-index: 1050 !important; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 800; background: linear-gradient(45deg, var(--secondary-color), var(--primary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.7rem; }
        .search-container { position: relative; flex-grow: 1; max-width: 450px; margin: 0 25px; }
        .search-box { width: 100%; border-radius: 10px; border: 2px solid #edf2f7; padding: 8px 15px 8px 40px; background: #f1f5f9; transition: 0.3s; }
        .search-box:focus { outline: none; border-color: var(--primary-color); background: #fff; box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.1); }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .nav-link { font-weight: 600; color: var(--dark-text) !important; border-radius: 8px; padding: 8px 12px !important; cursor: pointer; }
        .header-icon { font-size: 1.2rem; color: var(--dark-text); position: relative; padding: 8px; text-decoration: none !important; }
        .cart-badge { position: absolute; top: 0; right: -2px; background: #ef4444; color: white; font-size: 10px; font-weight: bold; padding: 2px 6px; border-radius: 50%; border: 2px solid #fff; }
        .btn-auth { background: var(--primary-color); color: white !important; border-radius: 10px; padding: 8px 18px !important; margin-left: 10px; box-shadow: 0 4px 10px rgba(37, 117, 252, 0.2); display: inline-flex; align-items: center; border: none; }
        .badge-admin { font-size: 10px; background: #f59e0b; color: white; padding: 2px 6px; border-radius: 4px; vertical-align: middle; margin-left: 5px; }
        .btn-edit-fast { font-size: 11px; padding: 2px 5px; color: #f59e0b; border: 1px solid #f59e0b; border-radius: 4px; transition: 0.2s; }
        .btn-edit-fast:hover { background: #f59e0b; color: white; text-decoration: none; }
        .dropdown-item:active { background-color: var(--primary-color); }
    </style>
</head>
<body>

<div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="fas fa-phone-alt mr-2 text-primary"></i> Hotline: 1900 8888
            <span class="ml-3"><i class="fas fa-truck mr-2 text-success"></i> Giao hàng siêu tốc 2h</span>
        </div>
        <div>
            <a href="/NguyenTheNgoc/Product/orderHistory" class="text-muted mr-3"><i class="fas fa-box mr-1"></i> Kiểm tra đơn hàng</a>
            <a href="#" class="text-muted"><i class="fas fa-question-circle mr-1"></i> Trợ giúp</a>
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
                <input class="form-control search-box" type="search" name="query" placeholder="Săn Deal hời, tìm Ngọc Sìto ngay...">
            </form>
        </div>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/NguyenTheNgoc/Product"><i class="fas fa-store mr-1"></i>Cửa hàng</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-th-large mr-1"></i>Danh mục
                    </a>
                    <div class="dropdown-menu border-0 shadow-lg mt-2" aria-labelledby="catDropdown" style="border-radius: 10px; min-width: 220px;">
                        <?php if (isset($categories) && !empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <div class="d-flex justify-content-between align-items-center px-3 dropdown-item-container">
                                    <a class="dropdown-item pl-0 py-2" href="/NguyenTheNgoc/Product/category/<?php echo $cat->id; ?>">
                                        <?php echo htmlspecialchars($cat->name); ?>
                                    </a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                                        <a href="/NguyenTheNgoc/Category/edit/<?php echo $cat->id; ?>" class="btn-edit-fast" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-primary font-weight-bold" href="/NguyenTheNgoc/Category">
                                <i class="fas fa-cog mr-2"></i>Quản lý danh mục
                            </a>
                        <?php else: ?>
                            <a class="dropdown-item disabled text-muted">Chưa có danh mục</a>
                        <?php endif; ?>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/NguyenTheNgoc/Product/orderHistory">
                        <i class="fas fa-history mr-1"></i> Lịch sử đơn
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="/NguyenTheNgoc/Cart" class="header-icon mx-lg-2">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-badge">
                            <?php 
                                $totalQty = 0;
                                if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                                    foreach ($_SESSION['cart'] as $item) {
                                        $totalQty += is_object($item) ? $item->quantity : ($item['quantity'] ?? 0);
                                    }
                                }
                                echo $totalQty; 
                            ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item dropdown ml-lg-2">
                    <?php 
                    $isLoggedIn = isset($_SESSION['user_id']); 
                    $userName = $isLoggedIn ? ($_SESSION['user_name'] ?? $_SESSION['username'] ?? $_SESSION['fullname'] ?? "Thành viên") : "";
                    ?>
                    <?php if ($isLoggedIn): ?>
                        <a class="nav-link btn-auth dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle mr-2"></i> <?php echo htmlspecialchars($userName); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg mt-2" aria-labelledby="userDropdown" style="border-radius: 12px; min-width: 220px;">
                            <div class="px-4 py-3 text-center">
                                <small class="text-muted">Xin chào,</small>
                                <h6 class="font-weight-bold mb-0 text-primary">
                                    <?php echo htmlspecialchars($userName); ?>
                                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') echo '<span class="badge-admin">Admin</span>'; ?>
                                </h6>
                            </div>
                            <div class="dropdown-divider"></div>
                            
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                                <a class="dropdown-item py-2 font-weight-bold text-success" href="/NguyenTheNgoc/Category">
                                    <i class="fas fa-list-alt mr-2"></i> Quản lý danh mục
                                </a>
                                <a class="dropdown-item py-2 font-weight-bold text-info" href="/NguyenTheNgoc/Product/add">
                                    <i class="fas fa-plus-circle mr-2"></i> Thêm sản phẩm
                                </a>
                                <div class="dropdown-divider"></div>
                            <?php endif; ?>

                            <a class="dropdown-item py-2" href="#"><i class="fas fa-user-edit mr-2 text-muted"></i> Hồ sơ cá nhân</a>
                            <a class="dropdown-item py-2" href="/NguyenTheNgoc/Product/orderHistory"><i class="fas fa-shopping-cart mr-2 text-muted"></i> Đơn mua của tôi</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-danger font-weight-bold" href="/NguyenTheNgoc/Account/logout">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</body>
</html>