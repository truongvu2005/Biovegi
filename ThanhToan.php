<?php
session_start();
require 'connect.php';

// --- 1. KIỂM TRA GIỎ HÀNG ---
// Nếu giỏ hàng trống thì đá về trang mua sắm
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: MuaSam.php");
    exit();
}

// --- 2. CẤU HÌNH TÀI KHOẢN NGÂN HÀNG (Lấy từ code cũ của bạn) ---
$MY_BANK_ID = 'MB';             // Ngân hàng MB Bank
$MY_ACCOUNT_NO = '0356565064';  // Số tài khoản
$MY_ACCOUNT_NAME = 'Le Thanh Thuan'; // Tên chủ tài khoản
$TEMPLATE = 'compact2';         // Mẫu QR gọn

// --- 3. TÍNH TỔNG TIỀN ĐƠN HÀNG ---
$total_money = 0;
// Lấy danh sách ID sản phẩm từ session
$ids = implode(',', array_keys($_SESSION['cart']));
// Truy vấn lấy giá tiền
$stmt = $conn->prepare("SELECT id, price FROM products WHERE id IN ($ids)");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $p) {
    $qty = $_SESSION['cart'][$p['id']]; // Số lượng trong giỏ
    $total_money += $p['price'] * $qty; // Cộng dồn tiền
}

// --- 4. XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT "ĐẶT HÀNG" ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_order'])) {
    
    // Kiểm tra đăng nhập (Bắt buộc đăng nhập mới được đặt)
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Vui lòng đăng nhập để đặt hàng!'); window.location.href='DangNhap.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $note = $_POST['note'];
    $payment_method = $_POST['payment_method']; // Giá trị sẽ là 'COD' hoặc 'BANKING'

    // Tạo nội dung ghi chú lưu vào DB
    $note_final = $note . " (Thanh toán: " . $payment_method . ")";
    $status = 'DangXuLy'; // Trạng thái mặc định

    try {
        // A. Lưu vào bảng orders
        $sql = "INSERT INTO orders (user_id, fullname, phone, address, note, total_money, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $fullname, $phone, $address, $note_final, $total_money, $status]);
        
        // B. Xóa giỏ hàng sau khi đặt thành công
        unset($_SESSION['cart']);

        // C. Thông báo và chuyển hướng về trang Lịch sử đơn hàng
        echo "<script>
                alert('Đặt hàng thành công! Cảm ơn bạn đã mua sắm.'); 
                window.location.href='DonHangCuaToi.php';
              </script>";
        exit();

    } catch(PDOException $e) {
        echo "Lỗi hệ thống: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - FreshFruit</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    
    <style>
        /* CSS riêng cho trang Thanh Toán */
        body { background-color: #f9f9f9; }
        .checkout-container {
            max-width: 1100px;
            margin: 100px auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr; /* Chia cột: Trái lớn, Phải nhỏ */
            gap: 30px;
            padding: 0 20px;
        }

        .checkout-section {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
            color: #2c3e50;
        }
        
        /* Form nhập liệu */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #34495e; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: #27ae60;
            outline: none;
        }

        /* Phần chọn phương thức thanh toán */
        .payment-option {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 12px;
            overflow: hidden;
            transition: 0.3s;
        }
        .payment-option:hover { border-color: #27ae60; }
        
        /* Ẩn nút radio mặc định */
        .payment-option input[type="radio"] { display: none; }

        .payment-label {
            display: flex;
            align-items: center;
            padding: 15px;
            cursor: pointer;
            background: #fff;
        }
        
        /* Icon phương thức */
        .payment-label i.fa-icon {
            font-size: 24px;
            margin-right: 15px;
            color: #7f8c8d;
            width: 30px;
            text-align: center;
        }

        /* Icon check (V) khi chọn */
        .check-mark {
            margin-left: auto;
            color: #ddd;
            font-size: 18px;
        }

        /* Trạng thái khi được chọn (Checked) */
        .payment-option input:checked + .payment-label {
            background-color: #f0f9eb;
        }
        .payment-option input:checked + .payment-label i.fa-icon { color: #27ae60; }
        .payment-option input:checked + .payment-label .check-mark {
            color: #27ae60;
            font-weight: bold;
        }
        .payment-option input:checked { border-color: #27ae60; }

        /* Khung hiển thị QR Code */
        .qr-section {
            display: none; /* Mặc định ẩn */
            text-align: center;
            padding: 20px;
            background: #fafafa;
            border-top: 1px dashed #ddd;
            animation: fadeIn 0.5s;
        }
        .qr-img {
            max-width: 200px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }
        .qr-note { font-size: 0.9rem; color: #555; margin-top: 5px; }
        .qr-amount { color: #c0392b; font-weight: bold; font-size: 1.1rem; }

        /* Tổng tiền và Nút đặt hàng */
        .order-summary {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px dashed #eee;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .total-price { color: #d35400; }

        .btn-order {
            width: 100%;
            padding: 15px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-order:hover { background-color: #219150; box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        /* Mobile */
        @media(max-width: 768px) {
            .checkout-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    
    <?php include 'header.php'; ?>

    <main>
        <form action="ThanhToan.php" method="POST" class="checkout-container">
            
            <div class="checkout-section">
                <h3 class="section-title"><i class="fas fa-map-marker-alt"></i> Thông tin giao hàng</h3>
                
                <div class="form-group">
                    <label>Họ và tên người nhận (*)</label>
                    <input type="text" name="fullname" required placeholder="VD: Nguyễn Văn A" value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Số điện thoại (*)</label>
                    <input type="text" name="phone" required placeholder="VD: 0912345678">
                </div>
                
                <div class="form-group">
                    <label>Địa chỉ nhận hàng (*)</label>
                    <input type="text" name="address" required placeholder="VD: 123 Đường ABC, Quận XYZ, TP.HCM">
                </div>
                
                <div class="form-group">
                    <label>Ghi chú đơn hàng (Tùy chọn)</label>
                    <textarea name="note" rows="3" placeholder="VD: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>
            </div>

            <div class="checkout-section">
                <h3 class="section-title"><i class="fas fa-wallet"></i> Phương thức thanh toán</h3>
                
                <div class="payment-option">
                    <input type="radio" name="payment_method" id="method_cod" value="COD" checked onchange="toggleQR(false)">
                    <label for="method_cod" class="payment-label">
                        <i class="fas fa-money-bill-wave fa-icon"></i>
                        <span>Thanh toán khi nhận hàng (COD)</span>
                        <i class="fas fa-check check-mark"></i>
                    </label>
                </div>

                <div class="payment-option">
                    <input type="radio" name="payment_method" id="method_banking" value="BANKING" onchange="toggleQR(true)">
                    <label for="method_banking" class="payment-label">
                        <i class="fas fa-qrcode fa-icon"></i>
                        <span>Chuyển khoản ngân hàng (VietQR)</span>
                        <i class="fas fa-check check-mark"></i>
                    </label>
                    
                    <div id="qr_code_box" class="qr-section">
                        <p style="margin-bottom: 10px; font-weight: 500;">Quét mã để thanh toán:</p>
                        
                        <?php
                            // Tạo link QR VietQR tự động
                            // Cú pháp: https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-<TEMPLATE>.png?amount=<AMOUNT>&addInfo=<CONTENT>&accountName=<NAME>
                            $qr_content = "Thanh toan FreshFruit";
                            $qr_url = "https://img.vietqr.io/image/$MY_BANK_ID-$MY_ACCOUNT_NO-$TEMPLATE.png?amount=$total_money&addInfo=".urlencode($qr_content)."&accountName=".urlencode($MY_ACCOUNT_NAME);
                        ?>
                        
                        <img src="<?php echo $qr_url; ?>" alt="Mã QR Thanh Toán" class="qr-img">
                        
                        <div class="qr-note">
                            <p>Ngân hàng: <b>MB Bank</b></p>
                            <p>Chủ TK: <b><?php echo $MY_ACCOUNT_NAME; ?></b></p>
                            <p>Số TK: <b><?php echo $MY_ACCOUNT_NO; ?></b></p>
                            <p>Số tiền: <span class="qr-amount"><?php echo number_format($total_money); ?> đ</span></p>
                            <p>Nội dung: <b><?php echo $qr_content; ?></b></p>
                        </div>
                    </div>
                </div>

                <div class="order-summary">
                    <div class="total-row">
                        <span>Tổng thanh toán:</span>
                        <span class="total-price"><?php echo number_format($total_money); ?> đ</span>
                    </div>
                    
                    <button type="submit" name="btn_order" class="btn-order" id="btn_submit_text">
                        Hoàn tất đặt hàng
                    </button>
                </div>
            </div>

        </form>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Hàm hiển thị/ẩn mã QR và đổi chữ nút bấm
        function toggleQR(show) {
            const qrBox = document.getElementById('qr_code_box');
            const btnText = document.getElementById('btn_submit_text');

            if (show) {
                qrBox.style.display = 'block'; // Hiện QR
                btnText.innerHTML = 'Tôi đã chuyển khoản & Đặt hàng'; // Đổi chữ nút
            } else {
                qrBox.style.display = 'none'; // Ẩn QR
                btnText.innerHTML = 'Hoàn tất đặt hàng'; // Trả về chữ cũ
            }
        }
    </script>
</body>
</html>