<?php
session_start();
require 'connect.php'; 

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Lấy thông tin user bao gồm cả ROLE
    $sql = "SELECT id, full_name, password, role FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // 2. Kiểm tra mật khẩu
        if (password_verify($password, $user['password'])) {
            
            // 3. Lưu Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role']; // Quan trọng: Lưu quyền hạn
            
            // 4. Kiểm tra quyền và chuyển hướng
            if ($user['role'] == 1) {
                // Nếu là Admin -> Vào trang quản trị
                header("Location: admin.php");
            } else {
                // Nếu là Khách -> Về trang chủ
                header("Location: TrangChu.php");
            }
            exit();
            
        } else {
            $error_message = "Mật khẩu không chính xác!";
        }
    } else {
        $error_message = "Email này chưa được đăng ký!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng Nhập - Biovegi</title>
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
          <h3>Đăng Nhập</h3>
          <p>Chào mừng bạn quay trở lại!</p>
        </div>

        <?php if(!empty($error_message)): ?>
            <div class="error-msg" style="color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="input-group">
            <label for="email">Email</label>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email" name="email" placeholder="Nhập email của bạn" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" />
            </div>
          </div>

          <div class="input-group">
            <label for="password">Mật khẩu</label>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required />
            </div>
          </div>

          <div class="options">
            <label class="remember-me">
              <input type="checkbox" name="remember" /> Ghi nhớ đăng nhập
            </label>
            <a href="#" class="forgot-pass">Quên mật khẩu?</a>
          </div>

          <button type="submit" class="btn-login">Đăng Nhập</button>
        </form>

        <div class="login-footer">
          <p>Bạn chưa có tài khoản? <a href="DangKy.php">Đăng ký ngay</a></p>
        </div>
      </div>
    </div>
  </body>
</html>