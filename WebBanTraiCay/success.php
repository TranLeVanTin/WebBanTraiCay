<?php
session_start();

// Kiểm tra xem có đặt hàng thành công không
if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
    header('Location: products.php');
    exit();
}

$order_details = $_SESSION['order_details'];
$order_number = 'DH' . date('Ymd') . rand(1000, 9999);

// Xóa session order
unset($_SESSION['order_success']);
unset($_SESSION['order_details']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công | Cửa Hàng Trái Cây Tươi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Andika', sans-serif;
        }
        
        .success-container {
            background: white;
            border-radius: 20px;
            padding: 50px;
            max-width: 600px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out 0.3s both;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .success-icon i {
            font-size: 60px;
            color: white;
        }
        
        .success-title {
            font-family: 'Delius Swash Caps';
            color: #28a745;
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .order-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #6c757d;
            font-weight: 600;
        }
        
        .info-value {
            color: #2c3e50;
            font-weight: bold;
        }
        
        .btn-continue {
            background: #28a745;
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.1em;
            font-weight: bold;
            border-radius: 25px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }
        
        .btn-continue:hover {
            background: #218838;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
            text-decoration: none;
        }
        
        .btn-home {
            background: #6c757d;
            color: white;
        }
        
        .btn-home:hover {
            background: #5a6268;
            color: white;
        }
        
        .note-box {
            background: rgba(32, 201, 151, 0.1);
            border-left: 4px solid #20c997;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }
        
        .note-box i {
            color: #20c997;
            font-size: 1.5em;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fa fa-check"></i>
        </div>
        
        <h1 class="success-title">Đặt Hàng Thành Công!</h1>
        <p class="lead text-muted">Cảm ơn bạn đã tin tưởng và mua hàng tại cửa hàng chúng tôi</p>
        
        <div class="order-info">
            <h5 style="color: #28a745; margin-bottom: 20px;">
                <i class="fa fa-file-text-o"></i> Thông Tin Đơn Hàng
            </h5>
            
            <div class="info-row">
                <span class="info-label">Mã đơn hàng:</span>
                <span class="info-value"><?php echo $order_number; ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Người nhận:</span>
                <span class="info-value"><?php echo htmlspecialchars($order_details['name']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Số điện thoại:</span>
                <span class="info-value"><?php echo htmlspecialchars($order_details['phone']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Địa chỉ giao hàng:</span>
                <span class="info-value"><?php echo htmlspecialchars($order_details['address']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tổng tiền:</span>
                <span class="info-value" style="color: #28a745; font-size: 1.3em;">
                    <?php echo number_format($order_details['total']); ?>đ
                </span>
            </div>
        </div>
        
        <div class="note-box">
            <div style="display: flex; align-items: flex-start;">
                <i class="fa fa-info-circle"></i>
                <div style="text-align: left; flex: 1;">
                    <strong>Lưu ý:</strong><br>
                    <small class="text-muted">
                        • Đơn hàng sẽ được giao trong vòng 2-4 giờ<br>
                        • Chúng tôi sẽ liên hệ xác nhận đơn hàng trong ít phút<br>
                        • Mã đơn hàng đã được gửi về email của bạn
                    </small>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="products.php" class="btn-continue">
                <i class="fa fa-shopping-basket"></i> Tiếp Tục Mua Sắm
            </a>
            <a href="index.php" class="btn-continue btn-home">
                <i class="fa fa-home"></i> Về Trang Chủ
            </a>
        </div>
        
        <div style="margin-top: 30px; padding-top: 25px; border-top: 2px solid #e9ecef;">
            <p class="text-muted mb-2">
                <i class="fa fa-phone"></i> Hotline hỗ trợ: <strong style="color: #28a745;">0123 456 789</strong>
            </p>
            <p class="text-muted">
                <i class="fa fa-envelope"></i> Email: <strong style="color: #28a745;">support@buontraicay.vn</strong>
            </p>
        </div>
    </div>
    
    <script>
        // Confetti effect (optional)
        setTimeout(function() {
            console.log('Order placed successfully!');
        }, 500);
    </script>
</body>
</html>