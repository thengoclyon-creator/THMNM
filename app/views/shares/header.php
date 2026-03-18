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

        /* 1. TOP BAR */
        .top-bar {
            background: #f8fafc;
            font-size: 13px;
            padding: 5px 0;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
        }

        /* 2. MAIN HEADER */
        .main-header {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 10px 0;
        }

        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.7rem;
        }

        /* 3. SEARCH BOX */
        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 450px;
            margin: 0 20px;
        }

        .search-box {
            width: 100%;
            border-radius: 10px;
            border: 2px solid #edf2f7;
            padding: 8px 15px 8px 40px;
            transition: 0.3s;
            background: #f1f5f9;
        }

        .search-box:focus {
            outline: none;
            border-color: var(--primary-color);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        /* 4. MENU LINKS */
        .nav-link {
            font-weight: 600;
            color: var(--dark-text) !important;
            padding: 8px 12px !important;
            border-radius: 8px;
            transition: 0.2s;
        }

        .nav-link:hover {
            background: rgba(37, 117, 252, 0.05);
            color: var(--primary-color) !important;
        }

        /* 5. CART & ICONS */
        .header-icon {
            font-size: 1.2rem;
            color: var(--dark-text);
            position: relative;
            padding: 8px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none !important;
        }

        .header-icon:hover { color: var(--primary-color); }

        .cart-badge {
            position: absolute;
            top: 0;
            right: -2px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .btn-auth {
            background: var(--primary-color);
            color: white !important;
            border-radius: 10px;
            padding: 8px 18px !important;
            margin-left: 10px;
            box-shadow: 0 4px 10px rgba(37, 117, 252, 0.2);
        }
    </style>
</head>
<body>

<div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="fas fa-phone-alt mr-2 text-primary"></i> Hotline: <strong>1900 8888</strong>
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

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/NguyenTheNgoc/Product"><i class="fas fa-store mr-1"></i>Cửa hàng</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/NguyenTheNgoc/Category"><i class="fas fa-th-large mr-1"></i>Danh mục</a>
                </li>
                
                <li class="nav-item">
                    <a href="/NguyenTheNgoc/Cart" class="header-icon mx-lg-2">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-badge">
                            <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/NguyenTheNgoc/Product/orderHistory" class="header-icon mr-lg-2" title="Lịch sử mua hàng">
                        <i class="fas fa-history"></i>
                    </a>
                </li>

                <li class="nav-item dropdown ml-lg-2">
                    <a class="nav-link btn-auth" href="#" id="userDropdown" data-toggle="dropdown">
                        <i class="fas fa-user-circle mr-1"></i> Tài khoản
                    </a>
                    <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg mt-3" style="border-radius: 12px;">
                        <div class="px-4 py-2">
                            <small class="text-muted">Xin chào,</small>
                            <h6 class="font-weight-bold mb-0">Thế Ngọc</h6>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2" href="#"><i class="fas fa-user-edit mr-2 text-muted"></i> Hồ sơ cá nhân</a>
                        <a class="dropdown-item py-2" href="/NguyenTheNgoc/Product/orderHistory"><i class="fas fa-shopping-basket mr-2 text-muted"></i> Đơn hàng đã mua</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2 text-danger font-weight-bold" href="#"><i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>