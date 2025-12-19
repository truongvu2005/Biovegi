<?php
session_start();
require 'connect.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Lấy danh sách đơn hàng của người dùng này (Sắp xếp mới nhất lên đầu)
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn Hàng Của Tôi - FreshFruit</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    
    <style>
        .history-container {
            max-width: 1000px;
            margin: 100px auto;
            padding: 20px;
            background: #fff;
            min-height: 400px;
        }
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .order-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .order-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .order-id {
            font-weight: 700;
            color: #27ae60;
            font-size: 1.1rem;
        }
        .order-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .order-body {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .order-info p {
            margin: 5px 0;
            color: #34495e;
        }
        .order-total {
            font-size: 1.2rem;
            color: #c0392b;
            font-weight: bold;
        }
        
        /* Badge trạng thái */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
        }
        .status-DangXuLy { background: #f39c12; color: #fff; } /* Cam */
        .status-DaThanhToan { background: #3498db; color: #fff; } /* Xanh dương */
        .status-DangGiao { background: #9b59b6; color: #fff; } /* Tím */
        .status-DaGiao { background: #2ecc71; color: #fff; } /* Xanh lá */
        .status-Huy { background: #e74c3c; color: #fff; } /* Đỏ */

        .btn-view-detail {
            margin-top: 10px;
            display: inline-block;
            text-decoration: none;
            color: #2980b9;
            font-weight: 500;
        }
        .empty-history {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .order-header, .order-body {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .status-badge {
                align-self: flex-start;
            }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="history-container">
        <h2 class="page-title"><i class="fas fa-history"></i> Lịch Sử Đơn Hàng</h2>

        <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Đơn hàng #<?php echo $order['id']; ?></span>
                            <span class="order-date"> - <?php echo date("d/m/Y H:i", strtotime($order['created_at'])); ?></span>
                        </div>
                        
                        <?php 
                            $status_text = '';
                            $status_class = 'status-' . $order['status'];
                            
                            switch($order['status']) {
                                case 'DangXuLy': $status_text = 'Đang xử lý'; break;
                                case 'DaThanhToan': $status_text = 'Đã thanh toán'; break;
                                case 'DangGiao': $status_text = 'Đang giao hàng'; break;
                                case 'DaGiao': $status_text = 'Giao thành công'; break;
                                case 'Huy': $status_text = 'Đã hủy'; break;
                                default: $status_text = $order['status'];
                            }
                        ?>
                        <span class="status-badge <?php echo $status_class; ?>">
                            <?php echo $status_text; ?>
                        </span>
                    </div>

                    <div class="order-body">
                        <div class="order-info">
                            <p><i class="fas fa-user"></i> Người nhận: <b><?php echo htmlspecialchars($order['fullname']); ?></b></p>
                            <p><i class="fas fa-phone"></i> SĐT: <?php echo htmlspecialchars($order['phone']); ?></p>
                            <p><i class="fas fa-map-marker-alt"></i> Địa chỉ: <?php echo htmlspecialchars($order['address']); ?></p>
                            <?php if(!empty($order['note'])): ?>
                                <p style="font-style: italic; color: #666;"><i class="fas fa-sticky-note"></i> Ghi chú: <?php echo htmlspecialchars($order['note']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="order-price">
                            <p>Tổng tiền:</p>
                            <div class="order-total"><?php echo number_format($order['total_money']); ?> đ</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-history">
                <i class="fas fa-box-open" style="font-size: 50px; margin-bottom: 20px;"></i>
                <p>Bạn chưa có đơn hàng nào.</p>
                <a href="MuaSam.php" style="color: #27ae60; font-weight: bold;">Mua sắm ngay</a>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>