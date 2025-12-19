<?php
// Kiểm tra nếu session chưa được start thì mới start (Tránh lỗi start 2 lần)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Lấy tên file hiện tại để highlight menu active (tô đậm)
$current_page = basename($_SERVER['PHP_SELF']);

// 2. Tính tổng số lượng sản phẩm đang có trong giỏ hàng
$total_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $total_items += $qty;
    }
}
?>

<header>
  <div class="header-container">
    
    <a href="TrangChu.php" class="logo" style="text-decoration: none; border: none;">
      <i class="fas fa-apple-alt"></i> Biovegi
      <style>.logo:after{display:none !important;}</style> 
    </a>

    <nav>
      <ul id="menu">
        <li>
            <a href="TrangChu.php" class="<?php echo ($current_page == 'TrangChu.php') ? 'active' : ''; ?>">Trang Chủ</a>
        </li>
        <li>
            <a href="MuaSam.php" class="<?php echo ($current_page == 'MuaSam.php') ? 'active' : ''; ?>">Mua Sắm</a>
        </li>
        <li>
            <a href="GioiThieu.php" class="<?php echo ($current_page == 'GioiThieu.php') ? 'active' : ''; ?>">Giới Thiệu</a>
        </li>
        <li>
            <a href="LienHe.php" class="<?php echo ($current_page == 'LienHe.php') ? 'active' : ''; ?>">Liên Hệ</a>
        </li>
        <li>
          <div class="user-menu">
            <a href="DonHangCuaToi.php" title="Đơn hàng của tôi">
                <i class="fas fa-file-invoice-dollar"></i> Đơn mua
            </a>
          </div>
        </li>
        <li>
          <div class="search-box">
            <form action="MuaSam.php" method="GET">
                <input type="text" name="keyword" placeholder="Tìm kiếm trái cây..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        </li>
        <li>
          <div class="cart-icon" id="cartIcon">
            <a href="GioHang.php" title="Giỏ hàng của bạn" style="color: inherit; text-decoration: none; position: relative; display: inline-block;">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount"><?php echo $total_items; ?></span>
            </a>
          </div>
        </li>
      </ul>
    </nav>
    
    <div class="auth-section">
        <?php if (isset($_SESSION['user_name'])): ?>
            <div class="user-menu">
                <span class="user-welcome">
                    Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                </span>
                <a href="DangXuat.php" class="btn-logout" title="Đăng xuất" style="margin-left: 10px;">
                    <i class="fas fa-sign-out-alt"></i> Thoát
                </a>
            </div>
        <?php else: ?>
            <a href="DangNhap.php" class="btn-login-link">
                <i class="fas fa-user"></i> Đăng Nhập
            </a>
        <?php endif; ?>
    </div>

    <div class="mobile-menu-btn" id="mobileMenuBtn">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</header>