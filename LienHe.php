<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Liên Hệ Với Chúng Tôi</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="css/header.css" />
    <link rel="stylesheet" href="css/LienHe.css" />
    <link rel="stylesheet" href="css/footer.css">
  </head>
  <body>
    
    <?php include 'header.php'; ?>

    <main style="padding-top: 80px;">
      <div class="contact-page-wrapper">
        <div class="container">
          <div class="contact-header">
            <h2>Liên Hệ Với Chúng Tôi</h2>
            <p>
              Chúng tôi luôn lắng nghe ý kiến của bạn. Hãy gửi tin nhắn cho chúng
              tôi nhé!
            </p>
          </div>

          <div class="contact-content">
            <div class="contact-info">
              <div class="info-box">
                <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="text">
                  <h3>Địa Chỉ</h3>
                  <p>123 Đường ABC, Quận 1, TP. Hồ Chí Minh</p>
                </div>
              </div>
              <div class="info-box">
                <div class="icon"><i class="fas fa-phone"></i></div>
                <div class="text">
                  <h3>Điện Thoại</h3>
                  <p>0905 123 456</p>
                </div>
              </div>
              <div class="info-box">
                <div class="icon"><i class="fas fa-envelope"></i></div>
                <div class="text">
                  <h3>Email</h3>
                  <p>hotro@freshfruit.vn</p>
                </div>
              </div>
            </div>

            <div class="contact-form-box">
              <form action="#">
                <h3>Gửi Tin Nhắn</h3>
                <div class="input-group">
                  <input type="text" placeholder="Họ và tên của bạn" required />
                </div>
                <div class="input-group">
                  <input type="email" placeholder="Email của bạn" required />
                </div>
                <div class="input-group">
                  <input type="text" placeholder="Số điện thoại" required />
                </div>
                <div class="input-group">
                  <textarea
                    rows="5"
                    placeholder="Nội dung tin nhắn..."
                    required
                  ></textarea>
                </div>
                <button type="submit" class="btn-submit">Gửi Ngay</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
    
    <?php include 'footer.php'; ?>
  </body>
</html>