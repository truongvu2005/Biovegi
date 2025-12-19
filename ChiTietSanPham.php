<?php 
// 1. Khởi động Session & Kết nối
session_start();
require 'connect.php'; 

// 2. Lấy ID sản phẩm
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$product) {
        echo "<div style='text-align:center; padding:50px;'>Sản phẩm không tồn tại! <a href='MuaSam.php'>Quay lại</a></div>";
        exit;
    }
} else {
    header("Location: MuaSam.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($product['name']); ?> - Chi Tiết</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <link rel="stylesheet" href="css/header.css" />
    <link rel="stylesheet" href="css/MuaSam.css" /> 
    <link rel="stylesheet" href="css/ChiTietSanPham.css" /> <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    
    <?php include 'header.php'; ?>

    <main>
        <div class="section">
            <a href="MuaSam.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại cửa hàng
            </a>
            
            <div class="product-detail-container">
                
                <div class="detail-image-box">
                    <img 
                        src="<?php echo htmlspecialchars($product['image']); ?>" 
                        alt="<?php echo htmlspecialchars($product['name']); ?>" 
                        class="detail-image"
                    >
                </div>
                
                <div class="detail-content">
                    <h1 class="detail-name">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h1>
                    
                    <p class="detail-price">
                        <?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ
                    </p>
                    
                    <p class="detail-category">
                        <strong>Danh mục:</strong> <span class="badge badge-info"><?php echo htmlspecialchars($product['category']); ?></span>
                    </p>
                    
                    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
                    
                    <h3 style="margin-bottom: 15px;">Thông tin sản phẩm:</h3>
                    <p class="detail-desc">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <?php if(!empty($product['recipe'])): ?>
                        <div class="recipe-box">
                            <div class="recipe-header">
                                <i class="fas fa-utensils"></i> Gợi ý món ngon
                            </div>
                            <div class="recipe-content">
                                <?php echo $product['recipe']; ?>
                            </div>
                            <div class="recipe-note">
                                * Bấm vào nguyên liệu màu đỏ để mua thêm.
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="action-buttons">
                        <a class="btn-add-to-cart" href="GioHang.php?action=add&id=<?php echo $product['id']; ?>'"
                                onclick="return confirm('Thêm sản phẩm này?');">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                        </a>
                      
                        
                        <a href="compare.php?p1=<?php echo $product['id']; ?>" class="btn-compare">
                            <i class="fas fa-balance-scale"></i> So sánh
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>