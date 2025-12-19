<?php
session_start();
require 'connect.php'; 

$error_message = "";

if (isset($_POST['btn-reg'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Kiểm tra Email đã tồn tại chưa
    $sql_check = "SELECT id FROM users WHERE email = :email";
    $check_stmt = $conn->prepare($sql_check);
    $check_stmt->bindParam(':email', $email);
    
    if ($check_stmt->execute()) {
        if ($check_stmt->rowCount() > 0) {
            $error_message = "Email này đã được sử dụng, vui lòng chọn email khác!";
        } else {
            // 2. Email chưa tồn tại -> Lưu vào DB
            // Mặc định role = 0 (Khách hàng) trong database hoặc không cần điền nếu đã set default
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Câu lệnh INSERT (Lưu ý: Không cần insert cột role nếu DB đã để Default là 0)
            $sql_insert = "INSERT INTO users (full_name, email, password, role) VALUES (:fullname, :email, :password, 0)";
            $insert_stmt = $conn->prepare($sql_insert);
            
            $insert_stmt->bindParam(':fullname', $fullname);
            $insert_stmt->bindParam(':email', $email);
            $insert_stmt->bindParam(':password', $hashed_password);

            if ($insert_stmt->execute()) {
                echo "<script>
                        alert('Đăng ký thành công! Vui lòng đăng nhập.');
                        window.location.href='DangNhap.php';
                      </script>";
                exit();
            } else {
                $errorInfo = $insert_stmt->errorInfo();
                $error_message = "Có lỗi xảy ra: " . $errorInfo[2];
            }
        }
    } else {
        $error_message = "Lỗi truy vấn cơ sở dữ liệu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng Ký - Biovegi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="css/DangNhap.css" />
  </head>
  <body>
    <div class="login-container">
      <div class="login-box">
        <a href="TrangChu.php" class="back-home">
          <i class="fas fa-arrow-left"></i> Về Trang Chủ
        </a>

        <div class="login-header">
          <h2 class="logo"><i class="fas fa-apple-alt"></i> Biovegi</h2>
          <h3>Đăng Ký</h3>
          <p>Tạo tài khoản để mua sắm ngay!</p>
        </div>
        
        <?php if(!empty($error_message)): ?>
            <div class="error-msg" style="color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="input-group">
            <label for="fullname">Họ và tên</label>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" id="fullname" name="fullname" placeholder="Nhập họ tên đầy đủ" required value="<?php echo isset($_POST['fullname']) ? $_POST['fullname'] : ''; ?>" />
            </div>
          </div>

          <div class="input-group">
            <label for="email">Email</label>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" />
            </div>
          </div>

          <div class="input-group">
            <label for="password">Mật khẩu</label>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" id="password" name="password" placeholder="Tạo mật khẩu" required />
            </div>
          </div>

          <button type="submit" class="btn-login" name="btn-reg">Đăng Ký</button>
        </form>

        <div class="login-footer">
          <p>Bạn đã có tài khoản? <a href="DangNhap.php">Đăng nhập ngay</a></p>
        </div>
      </div>
    </div>
  </body>
</html>