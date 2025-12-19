<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Giới Thiệu - FreshFruit</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="css/header.css" />
    <link rel="stylesheet" href="css/GioiThieu.css" />
    <link rel="stylesheet" href="css/footer.css" />
  </head>
  <body>
    
    <?php include 'header.php'; ?>

    <main style="padding-top: 80px;"> <div class="about-page-wrapper">
        <section class="story-section">
          <div class="container">
            <div class="story-row">
              <div class="story-img">
                <img
                  src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?q=80&w=1000&auto=format&fit=crop"
                  alt="Vườn trái cây"
                />
                <div class="img-shape"></div>
              </div>
              <div class="story-text">
                <h2>Khởi Nguồn Đam Mê</h2>
                <p>
                  Mọi thứ bắt đầu từ một khu vườn nhỏ vào năm 2015. Chúng tôi nhận
                  ra rằng, tìm kiếm trái cây thực sự "sạch" và "tươi" giữa lòng
                  thành phố là một điều xa xỉ.
                </p>
                <p>
                  Với khát khao mang hương vị nguyên bản từ vườn cây đến bàn ăn,
                  <strong>FreshFruit</strong> ra đời với tôn chỉ:
                  <em>"Chỉ bán những gì chúng tôi dám cho gia đình mình ăn"</em>.
                </p>

                <div class="mission-box">
                  <i class="fas fa-heart"></i>
                  <div>
                    <h4>Sứ Mệnh</h4>
                    <p>
                      Kết nối nông sản Việt chất lượng cao và tinh hoa trái cây
                      thế giới đến người tiêu dùng.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="stats-section">
          <div class="container">
            <div class="stats-grid">
              <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>15,000+</h3>
                <p>Khách hàng tin dùng</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-carrot"></i>
                <h3>300+</h3>
                <p>Loại trái cây</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-store"></i>
                <h3>8</h3>
                <p>Cửa hàng vật lý</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-award"></i>
                <h3>100%</h3>
                <p>Chứng nhận VietGAP</p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>

    <?php include 'footer.php'; ?>
  </body>
</html>