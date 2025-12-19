<?php 
// 1. Khởi động Session
session_start();

// 2. Kết nối đến cơ sở dữ liệu
require 'connect.php'; 
?>

<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mua Sắm - FreshFruit</title>
    
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    
    <link rel="stylesheet" href="css/MuaSam.css" />
    <link rel="stylesheet" href="css/header.css" />
    <link rel="stylesheet" href="css/footer.css">
  </head>
  <body>
    
    <?php include 'header.php'; ?>

    <main>
      <div id="shop" class="page active">
        <section class="section">
          <h2 class="section-title">Cửa Hàng Trái Cây 🛒</h2>
          
          <div class="shop-container">
            <div class="products-grid shop-products-grid">
              <?php
              try {
                  // 1. Chuẩn bị câu truy vấn cơ bản (Mẹo: dùng WHERE 1=1 để dễ nối chuỗi điều kiện)
                  $sql = "SELECT * FROM products WHERE 1=1";
                  $params = []; // Mảng chứa tham số để bind vào SQL
                  
                  $heading_text = "Tất cả sản phẩm"; // Dòng chữ tiêu đề hiển thị cho người dùng

                  // 2. Kiểm tra logic TÌM KIẾM (Ưu tiên cao nhất)
                  if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
                      $keyword = $_GET['keyword'];
                      // Nối thêm điều kiện tìm kiếm theo tên
                      $sql .= " AND name LIKE :kw";
                      $params['kw'] = "%$keyword%";
                      $heading_text = "Kết quả tìm kiếm cho: <strong>" . htmlspecialchars($keyword) . "</strong>";
                  }

                  // 3. Kiểm tra logic DANH MỤC (Nếu không tìm kiếm thì mới xét danh mục)
                  // Nếu muốn vừa tìm kiếm vừa lọc danh mục thì bỏ "else" đi
                  else if (isset($_GET['category']) && !empty($_GET['category'])) {
                      $category_filter = $_GET['category'];
                      $sql .= " AND category LIKE :cat";
                      $params['cat'] = "%$category_filter%";
                      $heading_text = "Danh mục: <strong>" . htmlspecialchars($category_filter) . "</strong>";
                  }

                  // 4. Sắp xếp sản phẩm mới nhất lên đầu
                  $sql .= " ORDER BY id DESC";

                  // 5. Thực thi truy vấn
                  $stmt = $conn->prepare($sql);
                  $stmt->execute($params);
                  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                  // --- HIỂN THỊ KẾT QUẢ ---
                  
                  // Hiển thị dòng thông báo đang xem gì
                  echo "<div style='width: 100%; grid-column: 1/-1; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;'>
                            <span>$heading_text</span>
                            <a href='MuaSam.php' style='color: #c0392b; text-decoration: none; font-size: 0.9rem;'><i class='fas fa-sync'></i> Xem tất cả</a>
                        </div>";

                  if($products) {
                      foreach($products as $product) {
                          $price_formatted = number_format($product['price'], 0, ',', '.');
              ?>
                  <div class="product-card">
                    <a href="ChiTietSanPham.php?id=<?php echo $product['id']; ?>" class="product-link" style="text-decoration: none; color: inherit;">
                        <img
                          src="<?php echo htmlspecialchars($product['image']); ?>"
                          alt="<?php echo htmlspecialchars($product['name']); ?>"
                          class="product-image"
                        />
                    </a>

                    <div class="product-info">
                      <a href="ChiTietSanPham.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: inherit;">
                          <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                      </a>
                      <span style="font-size: 12px; color: #888;"><?php echo htmlspecialchars($product['category']); ?></span>
                      <p class="product-price"><?php echo $price_formatted; ?> VNĐ</p>
                      
                      <button class="btn-add-to-cart" 
                              onclick="window.location.href='GioHang.php?action=add&id=<?php echo $product['id']; ?>'">
                          <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                      </button>
                    </div>
                  </div>
                  <?php 
                      } 
                  } else {
                      // Giao diện khi KHÔNG TÌM THẤY sản phẩm nào
                      echo "<div style='text-align:center; width:100%; grid-column: 1/-1; padding: 50px; background: #f9f9f9; border-radius: 8px;'>
                              <img src='https://cdn-icons-png.flaticon.com/512/6134/6134065.png' style='width: 60px; margin-bottom: 15px; opacity: 0.5;'>
                              <p style='color: #666; font-size: 1.1rem;'>Rất tiếc, không tìm thấy sản phẩm nào phù hợp!</p>
                              <a href='MuaSam.php' class='btn-primary' style='display:inline-block; margin-top:15px; padding:10px 25px; background:#4CAF50; color:white; text-decoration:none; border-radius:20px;'>
                                <i class='fas fa-arrow-left'></i> Quay lại cửa hàng
                              </a>
                            </div>";
                  }
              } catch (PDOException $e) {
                  echo "Lỗi hệ thống: " . $e->getMessage();
              }
              ?>
            </div>
          </div>
        </section>
      </div>
    </main>
    
    <script>
        // Script cho menu mobile
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('menu');
        if(mobileMenuBtn){
            mobileMenuBtn.addEventListener('click', () => {
                menu.classList.toggle('active');
            });
        }
        // Đã xóa hàm addToCart cũ vì không cần dùng alert nữa
    </script>
    
    <?php include 'footer.php'; ?>
  </body>
</html>