<?php
session_start();
require 'connect.php'; 

// 3. Lấy 8 sản phẩm hiển thị ra trang chủ (Ví dụ: Sản phẩm mới nhất)
$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
$stmt = $conn->prepare($sql);
$stmt->execute();
$featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="FreshFruit - Cửa hàng trái cây tươi nhập khẩu và nội địa chất lượng cao. Giao hàng nhanh 2h, đảm bảo an toàn VietGAP."
    />
    <meta
      name="keywords"
      content="trái cây tươi, trái cây nhập khẩu, táo mỹ, cam úc, xoài cát, bơ booth"
    />
    <title>FreshFruit - Trái Cây Tươi Nhập Khẩu</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/header.css" />
    
  </head>
  <body>
    <?php include 'header.php'; ?>

    <main>
      <div id="home" class="page active">
        <section class="hero">
          <img src="asset/img/GioiThieu/introduce-1.jpg" alt="" />
        </section>
        <section class="section">

          <h2 class="section-title">Sản phẩm Nổi Bật</h2>
          <div class="products-grid" id="featuredProducts">
          <?php foreach ($featured_products as $product): ?>
              <div style="text-align: center;  width: 100%; height: 470px;" class="product-card" data-category="<?php echo strtolower($product['category']); ?>" data-price="<?php echo $product['price']; ?>">
                  <a href="ChiTietSanPham.php?id=<?php echo $product['id']; ?>" class="view-detail">
                  <img  style="  width: 100%; height: 300px;" src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" />
                  <h3><?php echo $product['name']; ?></h3>
                  <p class="price-current"><?php echo number_format($product['price'], 0, ',', '.') . ' VNĐ'; ?></p>
                  <p class="product-category"><?php echo $product['category']; ?></p>
                  <a href="ChiTietSanPham.php?id=<?php echo $product['id']; ?>" class="btn-primary">Xem chi tiết</a>
                  </a>
              </div>
          <?php endforeach; ?>
          </div>

          <h2 class="section-title">Danh Mục Nổi Bật</h2>
          <div class="categories">
              <a href="MuaSam.php?category=táo" class="category-card" style="text-decoration: none; color: inherit;">
                  <div class="category-icon">
                      <img src="asset/img/Tao.png" alt="" />
                  </div>
                  <h3>Táo</h3>
              </a>

              <a href="MuaSam.php?category=cam" class="category-card" style="text-decoration: none; color: inherit;">
                  <div class="category-icon">
                      <img src="asset/img/Cam.png" alt="" />
                  </div>
                  <h3>Cam</h3>
              </a>

              <a href="MuaSam.php?category=xoài" class="category-card" style="text-decoration: none; color: inherit;">
                  <div class="category-icon">
                      <img src="asset/img/Xoai.png" alt="" />
                  </div>
                  <h3>Xoài</h3>
              </a>

              <a href="MuaSam.php?category=bơ" class="category-card" style="text-decoration: none; color: inherit;">
                  <div class="category-icon">
                      <img src="asset/img/Bơ.png" alt="" />
                  </div>
                  <h3>Bơ</h3>
              </a>
          </div>
        </section>

        <section class="features">
          <div class="features-grid">
            <div class="feature-card">
              <div class="feature-icon">
                <img
                  src="asset/img/GioiThieu/SanPhamNoiBat-GiaoHang.jpg"
                  alt=""
                />
              </div>
              <h3>Giao Hàng Nhanh 2H</h3>
              <p>Miễn phí giao hàng cho đơn từ 200k trong nội thành</p>
            </div>
            <div class="feature-card">
              <div class="feature-icon">
                <img
                  src="asset/img/GioiThieu/SanPhamNoiBat-TraiCayNhapKhau.jpg"
                  alt=""
                />
              </div>
              <h3>Trái Cây Nhập Khẩu</h3>
              <p>Nhập khẩu trực tiếp từ Úc, Mỹ, Nhật Bản</p>
            </div>
            <div class="feature-card">
              <div class="feature-icon">
                <img src="asset/img/GioiThieu/DamBaoAnToan.png" alt="" />
              </div>
              <h3>Đảm Bảo An Toàn</h3>
              <p>100% trái cây đạt chuẩn VietGAP</p>
            </div>
            <div class="feature-card">
              <div class="feature-icon">
                <img
                  src="asset/img/GioiThieu/SanPhamNoiBat-DoiTraHangHoa.png"
                  alt=""
                />
              </div>
              <h3>Đổi Trả 24H</h3>
              <p>Đổi trả miễn phí nếu không hài lòng</p>
            </div>
          </div>
        </section>
      </div>

      <div id="shop" class="page">
        <section class="section">
          <h2 class="section-title">Cửa Hàng Trái Cây</h2>
          <div class="shop-container">
            <aside class="filters">
              <div class="filter-group">
                <h3>Danh Mục</h3>
                <div class="filter-option">
                  <input type="checkbox" id="cat-all" value="all" checked />
                  <label for="cat-all">Tất cả</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-tao" value="táo" />
                  <label for="cat-tao">Táo</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-cam" value="cam" />
                  <label for="cat-cam">Cam</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-xoai" value="xoài" />
                  <label for="cat-xoai">Xoài</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-bo" value="bơ" />
                  <label for="cat-bo">Bơ</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-viet-quat" value="việt quất" />
                  <label for="cat-viet-quat">Việt Quất</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="cat-dua" value="dưa" />
                  <label for="cat-dua">Dưa</label>
                </div>
              </div>

              <div class="filter-group">
                <h3>Khoảng Giá</h3>
                <div class="filter-option">
                  <input type="checkbox" id="price-1" value="0-100" />
                  <label for="price-1">Dưới 100k</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="price-2" value="100-200" />
                  <label for="price-2">100k - 200k</label>
                </div>
                <div class="filter-option">
                  <input type="checkbox" id="price-3" value="200-500" />
                  <label for="price-3">200k - 500k</label>
                </div>
              </div>
            </aside>
          </div>
        </section>
      </div>
    </main>
  </body>
  <?php include 'footer.php'; ?>
</html>



<div class="products-grid shop-products-grid">
  <?php
  try {
      // 1. Kiểm tra xem có tham số category trên đường dẫn không
      $category_filter = isset($_GET['category']) ? $_GET['category'] : '';

      // 2. Viết câu SQL dựa trên điều kiện
      if ($category_filter) {
          // Nếu có danh mục -> Lọc theo danh mục (Sử dụng LIKE để tìm kiếm gần đúng)
          $sql = "SELECT * FROM products WHERE category LIKE :cat ORDER BY id DESC";
          $stmt = $conn->prepare($sql);
          // Thêm dấu % để tìm kiếm linh hoạt (ví dụ 'táo' sẽ tìm thấy 'Táo Mỹ', 'Táo Envy')
          $stmt->execute(['cat' => "%$category_filter%"]); 
      } else {
          // Nếu không có danh mục -> Lấy tất cả
          $sql = "SELECT * FROM products ORDER BY id DESC";
          $stmt = $conn->prepare($sql);
          $stmt->execute();
      }

      $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

      if($products) {
          foreach($products as $product) {
              $price_formatted = number_format($product['price'], 0, ',', '.');
  ?>
      <div class="product-card">
          </div>
  <?php 
          } 
      } else {
          echo "<div style='text-align:center; width:100%; grid-column: 1/-1;'>
                  <p>Không tìm thấy sản phẩm nào thuộc danh mục này.</p>
                  <a href='MuaSam.php' class='btn-primary'>Xem tất cả</a>
                </div>";
      }
  } catch (PDOException $e) {
      echo "Lỗi: " . $e->getMessage();
  }
  ?>
</div>