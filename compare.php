<?php
// 1. Khởi động Session & Kết nối
session_start();
require 'connect.php'; // Đảm bảo file này dùng PDO

// 2. Lấy danh sách tất cả sản phẩm (Để đổ vào ô chọn)
$stmt = $conn->prepare("SELECT id, name FROM products");
$stmt->execute();
$all_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Lấy thông tin 2 sản phẩm được chọn (Nếu có)
$p1_id = isset($_GET['p1']) ? $_GET['p1'] : 0;
$p2_id = isset($_GET['p2']) ? $_GET['p2'] : 0;

$product1 = null;
$product2 = null;

// Hàm lấy sản phẩm theo ID (Viết hàm cho gọn code)
function getProduct($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($p1_id) $product1 = getProduct($conn, $p1_id);
if ($p2_id) $product2 = getProduct($conn, $p2_id);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>So sánh sản phẩm - FreshFruit</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/compare.css"> </head>
<body>

    <?php include 'header.php'; ?>

    <main class="compare-main">
        <div class="compare-container">
            <h1 class="compare-title">⚖️ So Sánh Dinh Dưỡng</h1>
            
            <form action="" method="GET" class="compare-form">
                <div class="select-box">
                    <label>Sản phẩm 1</label>
                    <select name="p1" onchange="this.form.submit()">
                        <option value="">-- Chọn trái cây --</option>
                        <?php foreach($all_products as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($p1_id == $p['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="vs-circle">VS</div>

                <div class="select-box">
                    <label>Sản phẩm 2</label>
                    <select name="p2" onchange="this.form.submit()">
                        <option value="">-- Chọn trái cây --</option>
                        <?php foreach($all_products as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($p2_id == $p['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <?php if($product1 && $product2): ?>
                <div class="table-wrapper">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th width="20%">Tiêu chí</th>
                                <th width="40%" class="col-p1"><?php echo htmlspecialchars($product1['name']); ?></th>
                                <th width="40%" class="col-p2"><?php echo htmlspecialchars($product2['name']); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Hình ảnh</td>
                                <td><img src="<?php echo htmlspecialchars($product1['image']); ?>" class="p-img"></td>
                                <td><img src="<?php echo htmlspecialchars($product2['image']); ?>" class="p-img"></td>
                            </tr>
                            
                            <tr>
                                <td>Giá bán</td>
                                <td class="p-price"><?php echo number_format($product1['price']); ?> đ</td>
                                <td class="p-price"><?php echo number_format($product2['price']); ?> đ</td>
                            </tr>

                            <tr>
                                <td>Loại</td>
                                <td><span class="badge"><?php echo htmlspecialchars($product1['category']); ?></span></td>
                                <td><span class="badge"><?php echo htmlspecialchars($product2['category']); ?></span></td>
                            </tr>

                            <tr class="row-nutrition">
                                <td>Hàm lượng dinh dưỡng<br><small>(Trong 100g)</small></td>
                                <td class="p-desc"><?php echo nl2br(htmlspecialchars($product1['description'])); ?></td>
                                <td class="p-desc"><?php echo nl2br(htmlspecialchars($product2['description'])); ?></td>
                            </tr>

                            <tr>
                                <td>Mua ngay</td>
                                <td>
                                    <a href="ChiTietSanPham.php?id=<?php echo $product1['id']; ?>" class="btn-view">Xem chi tiết</a>
                                </td>
                                <td>
                                    <a href="ChiTietSanPham.php?id=<?php echo $product2['id']; ?>" class="btn-view">Xem chi tiết</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php elseif($p1_id || $p2_id): ?>
                <div class="alert-message">
                    Bạn cần chọn thêm 1 sản phẩm nữa để bắt đầu so sánh!
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-balance-scale"></i>
                    <p>Vui lòng chọn 2 loại trái cây phía trên để so sánh.</p>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>