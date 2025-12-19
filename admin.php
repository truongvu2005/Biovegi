<?php
session_start();
require 'connect.php';

// --- 1. KIỂM TRA BẢO MẬT ---
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}
// Kiểm tra quyền Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    echo "<script>
            alert('Bạn không có quyền truy cập trang quản trị!'); 
            window.location.href='TrangChu.php';
          </script>";
    exit();
}

$message = "";
$edit_product = null;

// --- 2. XỬ LÝ DỮ LIỆU (POST) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // A. XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (MỚI THÊM)
    if (isset($_POST['update_order_status'])) {
        $order_id = $_POST['order_id'];
        $status = $_POST['status']; // Ví dụ: DaThanhToan
        
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            $message = "Đã cập nhật trạng thái đơn hàng #$order_id thành công!";
        } else {
            $message = "Lỗi khi cập nhật trạng thái đơn hàng.";
        }
    }

    // B. XỬ LÝ XÓA SẢN PHẨM
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = "Đã xóa sản phẩm thành công!";
        } else {
            $message = "Lỗi khi xóa sản phẩm.";
        }
    }

    // C. XỬ LÝ THÊM HOẶC SỬA SẢN PHẨM
    if (isset($_POST['save_product'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $recipe = $_POST['recipe'];
        $id = $_POST['product_id'];

        // Xử lý ảnh
        $imagePath = "";
        if ($id) {
            $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $oldItem = $stmt->fetch(PDO::FETCH_ASSOC);
            $imagePath = $oldItem['image'];
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "asset/img/";
            if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
            $target_file = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $imagePath = $target_file;
            }
        }

        try {
            if ($id) {
                // Update
                $sql = "UPDATE products SET name=?, price=?, image=?, category=?, description=?, recipe=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$name, $price, $imagePath, $category, $description, $recipe, $id]);
                $message = "Cập nhật sản phẩm thành công!";
            } else {
                // Insert
                if(empty($imagePath)){
                     $message = "Vui lòng chọn hình ảnh cho sản phẩm mới!";
                } else {
                    $sql = "INSERT INTO products (name, price, image, category, description, recipe) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$name, $price, $imagePath, $category, $description, $recipe]);
                    $message = "Thêm sản phẩm mới thành công!";
                }
            }
            // Refresh trang để tránh gửi lại form
            if(!$id && strpos($message, 'thành công') !== false) { 
                header("Location: admin.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Lỗi SQL: " . $e->getMessage();
        }
    }
}

// --- 3. LẤY DỮ LIỆU ĐỂ HIỂN THỊ (GET) ---

// A. Lấy danh sách ĐƠN HÀNG (Mới nhất lên đầu)
$stmt_orders = $conn->prepare("SELECT * FROM orders ORDER BY created_at DESC");
$stmt_orders->execute();
$orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

// B. Lấy thông tin SẢN PHẨM sửa (nếu có)
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// C. Lấy danh sách SẢN PHẨM
$stmt_products = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt_products->execute();
$products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị Hệ Thống - FreshFruit</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/admin.css"> 
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="main-content" style="padding-top: 20px;">
        
        <?php if(!empty($message)): ?>
            <div class="alert">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h2 class="section-title"><i class="fas fa-shopping-cart"></i> Quản Lý Đơn Hàng</h2>
        
        <div class="order-table-container">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái hiện tại</th>
                            <th>Xử lý thanh toán/Giao hàng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($orders) > 0): ?>
                            <?php foreach($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($order['fullname']); ?><br>
                                        <small><?php echo htmlspecialchars($order['phone']); ?></small><br>
                                        <small>Note: <?php echo htmlspecialchars($order['note']); ?></small>
                                    </td>
                                    <td style="color: #c0392b; font-weight: bold;">
                                        <?php echo number_format($order['total_money']); ?> đ
                                    </td>
                                    <td><?php echo date("d/m/Y H:i", strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $order['status']; ?>">
                                            <?php 
                                            switch($order['status']){
                                                case 'DangXuLy': echo 'Chờ xử lý'; break;
                                                case 'DaThanhToan': echo 'Đã thanh toán'; break;
                                                case 'DangGiao': echo 'Đang giao'; break;
                                                case 'DaGiao': echo 'Hoàn tất'; break;
                                                case 'Huy': echo 'Đã hủy'; break;
                                                default: echo $order['status'];
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="admin.php" style="display: flex; gap: 5px;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="update_order_status" value="1">
                                            
                                            <select name="status" class="status-select">
                                                <option value="DangXuLy" <?php echo ($order['status']=='DangXuLy')?'selected':''; ?>>Chờ xử lý</option>
                                                <option value="DaThanhToan" <?php echo ($order['status']=='DaThanhToan')?'selected':''; ?>>Xác nhận thanh toán</option>
                                                <option value="DangGiao" <?php echo ($order['status']=='DangGiao')?'selected':''; ?>>Đang giao hàng</option>
                                                <option value="DaGiao" <?php echo ($order['status']=='DaGiao')?'selected':''; ?>>Giao thành công</option>
                                                <option value="Huy" <?php echo ($order['status']=='Huy')?'selected':''; ?>>Hủy đơn</option>
                                            </select>
                                            
                                            <button type="submit" class="btn-update-status" title="Lưu trạng thái">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding: 20px;">Chưa có đơn hàng nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <h2 class="section-title"><i class="fas fa-box"></i> Quản Lý Sản Phẩm</h2>

        <div class="admin-container"> <div class="admin-form-card">
                <h3>
                    <i class="fas fa-edit"></i> 
                    <?php echo $edit_product ? 'Cập Nhật Sản Phẩm' : 'Thêm Sản Phẩm Mới'; ?>
                </h3>
                
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" value="<?php echo $edit_product ? $edit_product['id'] : ''; ?>">

                    <div class="form-group">
                        <label>Tên sản phẩm (*)</label>
                        <input type="text" name="name" required 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>"
                               placeholder="VD: Táo Envy Mỹ">
                    </div>

                    <div class="form-group">
                        <label>Giá bán (VNĐ) (*)</label>
                        <input type="number" name="price" required 
                               value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                               placeholder="VD: 150000">
                    </div>

                    <div class="form-group">
                        <label>Danh mục (*)</label>
                        <select name="category" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php 
                                $cats = ['Táo', 'Cam', 'Xoài', 'Bơ', 'Dưa', 'Nho', 'Việt Quất', 'Khác'];
                                foreach($cats as $c){
                                    $selected = ($edit_product && $edit_product['category'] == $c) ? 'selected' : '';
                                    echo "<option value='$c' $selected>$c</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <?php if($edit_product && $edit_product['image']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="<?php echo $edit_product['image']; ?>" style="height: 60px; border-radius: 4px; border: 1px solid #ddd;">
                            </div>
                        <?php endif; ?>
                        
                        <input type="file" name="image" accept="image/*" <?php echo $edit_product ? '' : 'required'; ?>>
                    </div>

                    <div class="form-group">
                        <label>Mô tả chi tiết</label>
                        <textarea name="description" rows="5" placeholder="Mô tả về hương vị, xuất xứ..."><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gợi ý món ngon</label>
                        <textarea name="recipe" rows="3" placeholder="VD: Salad táo, Nước ép..."><?php echo $edit_product ? htmlspecialchars($edit_product['recipe']) : ''; ?></textarea>
                    </div>

                    <button type="submit" name="save_product" class="btn-save">
                        <i class="fas fa-save"></i> <?php echo $edit_product ? 'Lưu Thay Đổi' : 'Thêm Sản Phẩm'; ?>
                    </button>

                    <?php if($edit_product): ?>
                        <a href="admin.php" class="btn-cancel">Hủy bỏ & Quay lại thêm mới</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="admin-table-card">
                <h3>Danh Sách Sản Phẩm (<?php echo count($products); ?>)</h3>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th width="50">ID</th>
                                <th width="70">Ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Giá</th>
                                <th>Danh mục</th>
                                <th style="text-align: center;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($products) > 0): ?>
                                <?php foreach($products as $p): ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></td>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($p['image']); ?>" class="prod-img-thumb" alt="img">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
                                        <td style="color: #d35400; font-weight: 500;">
                                            <?php echo number_format($p['price']); ?> đ
                                        </td>
                                        <td><span class="badge-category"><?php echo htmlspecialchars($p['category']); ?></span></td>
                                        <td style="text-align: center; min-width: 120px;">
                                            <a href="admin.php?edit=<?php echo $p['id']; ?>" class="action-btn btn-edit" title="Sửa">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="admin.php" method="POST" style="display:inline-block;" 
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa không?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                                <button type="submit" class="action-btn btn-delete" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center; padding: 30px;">Chưa có sản phẩm.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>