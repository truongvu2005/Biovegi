<?php
session_start();
require 'connect.php';

// --- XỬ LÝ BACKEND GIỎ HÀNG (GIỮ NGUYÊN) ---
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

// Thêm
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) { $_SESSION['cart'][$id]++; } else { $_SESSION['cart'][$id] = 1; }
    header("Location: GioHang.php"); exit();
}
// Xóa
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) { unset($_SESSION['cart'][$id]); }
    header("Location: GioHang.php"); exit();
}
// Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $id = intval($id); $qty = intval($qty);
            if ($qty <= 0) { unset($_SESSION['cart'][$id]); } else { $_SESSION['cart'][$id] = $qty; }
        }
    }
    header("Location: GioHang.php"); exit();
}

// --- LẤY DỮ LIỆU HIỂN THỊ ---
$cart_items = [];
$total_money = 0;
$has_items = !empty($_SESSION['cart']);

if ($has_items) {
    $product_ids = array_keys($_SESSION['cart']);
    if (count($product_ids) > 0) {
        $ids_string = implode(',', $product_ids);
        $sql = "SELECT id, name, price, image FROM products WHERE id IN ($ids_string)";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($products as $p) {
            $id = $p['id'];
            $qty = $_SESSION['cart'][$id];
            $subtotal = $p['price'] * $qty;
            $total_money += $subtotal;
            $cart_items[] = [
                'id' => $p['id'], 'name' => $p['name'], 'image' => $p['image'],
                'price' => $p['price'], 'qty' => $qty, 'subtotal' => $subtotal
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - FreshFruit</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/GioHang.css"> 
</head>
<body>
    
    <?php include 'header.php'; ?>

    <main class="cart-wrapper">
        <div class="container">
            <div class="cart-header-top">
                <h1>Giỏ Hàng <span class="count-badge"><?php echo count($cart_items); ?> món</span></h1>
                <a href="MuaSam.php" class="back-link"><i class="fas fa-chevron-left"></i> Tiếp tục mua sắm</a>
            </div>

            <?php if (!$has_items || empty($cart_items)): ?>
                <div class="empty-state">
                    <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Empty Cart" width="150">
                    <h3>Giỏ hàng của bạn đang trống</h3>
                    <a href="MuaSam.php" class="btn-primary">Đến cửa hàng ngay</a>
                </div>
            <?php else: ?>
                
                <form action="GioHang.php" method="POST" class="cart-grid">
                    <div class="cart-items-section">
                        <div class="table-responsive">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>Đơn giá</th>
                                        <th>Số lượng</th>
                                        <th>Thành tiền</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="product-info">
                                                <div class="img-wrapper"><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="img"></div>
                                                <div class="details">
                                                    <a href="ChiTietSanPham.php?id=<?php echo $item['id']; ?>" class="name"><?php echo htmlspecialchars($item['name']); ?></a>
                                                    <span class="mobile-price"><?php echo number_format($item['price']); ?> đ</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="desktop-price"><?php echo number_format($item['price']); ?> đ</td>
                                        <td>
                                            <div class="qty-control">
                                                <input type="number" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>" min="1">
                                            </div>
                                        </td>
                                        <td class="subtotal"><?php echo number_format($item['subtotal']); ?> đ</td>
                                        <td>
                                            <a href="GioHang.php?action=remove&id=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Xóa sản phẩm này?');"><i class="fas fa-times"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-actions-bottom">
                            <button type="submit" name="update_cart" class="btn-secondary"><i class="fas fa-sync-alt"></i> Cập nhật giỏ hàng</button>
                        </div>
                    </div>

                    <div class="cart-summary-section">
                        <div class="summary-card">
                            <h3>Tổng đơn hàng</h3>
                            <div class="summary-row">
                                <span>Tạm tính</span>
                                <span><?php echo number_format($total_money); ?> đ</span>
                            </div>
                            <div class="summary-row">
                                <span>Phí vận chuyển</span>
                                <span class="free-ship">Miễn phí</span>
                            </div>
                            <div class="divider"></div>
                            <div class="summary-total">
                                <span>Tổng cộng</span>
                                <span class="total-price"><?php echo number_format($total_money); ?> đ</span>
                            </div>
                            
                            <div class="checkout-buttons">
                                <a href="ThanhToan.php" class="btn-checkout">
                                    Tiến Hành Thanh Toán <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>