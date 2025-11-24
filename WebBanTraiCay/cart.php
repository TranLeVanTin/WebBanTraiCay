<?php
require("includes/common.php");
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: products.php?login_required=1');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT p.id, p.name, p.price FROM users_products up 
          INNER JOIN products p ON up.item_id = p.id 
          WHERE up.user_id='$user_id' AND up.status='Added to cart'";
$result = mysqli_query($con, $query);

$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'];
}

$shipping_fee = $total > 500000 ? 0 : 30000;
$final_total = $total + $shipping_fee;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng | Buôn trái cây</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
            padding-bottom: 100px;
        }
        
        .cart-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 50px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.3);
        }
        
        .cart-header h1 {
            font-family: 'Delius Swash Caps';
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin-top: 50px;
        }
        
        .breadcrumb-custom {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .breadcrumb-custom a {
            color: #28a745;
            text-decoration: none;
        }
        
        .breadcrumb-custom a:hover {
            text-decoration: underline;
        }
        
        .cart-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .cart-title {
            color: #28a745;
            font-family: 'Delius Swash Caps';
            font-size: 1.8em;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #28a745;
        }
        
        .cart-item {
            background: #f8f9fa;
            border-left: 4px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .cart-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: #fff;
        }
        
        .product-name {
            color: #2c3e50;
            font-size: 1.2em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: #28a745;
            font-size: 1.3em;
            font-weight: bold;
        }
        
        .btn-remove {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            transition: all 0.3s;
            font-size: 0.9em;
            line-height: 1.1em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;         /* Chữ giữa theo chiều dọc */
            justify-content: center; 
        }
        
        .btn-remove:hover {
            background: #c82333;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            text-decoration: none;
        }
        
        .summary-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.2);
            position: sticky;
            top: 20px;
        }
        
        .summary-title {
            font-family: 'Delius Swash Caps';
            font-size: 1.5em;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            font-size: 1.1em;
        }
        
        .summary-row.total {
            border-top: 2px solid white;
            border-bottom: none;
            margin-top: 15px;
            padding-top: 20px;
            font-size: 1.4em;
            font-weight: bold;
        }
        
        .btn-checkout {
            background: #ffc107;
            color: #000;
            border: none;
            padding: 15px;
            font-size: 1.2em;
            font-weight: bold;
            border-radius: 10px;
            transition: all 0.3s;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .btn-checkout:hover {
            background: #ffb300;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
            text-decoration: none;
        }
        
        .empty-cart-box {
            background: white;
            border-radius: 15px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        }
        
        .empty-cart-icon {
            font-size: 100px;
            color: #dee2e6;
            margin-bottom: 30px;
        }
        
        .empty-cart-box h3 {
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .btn-shopping {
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
        }
        
        .btn-shopping:hover {
            background: #218838;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
            text-decoration: none;
        }
        
        .btn-continue {
            background: transparent;
            color: #28a745;
            border: 2px solid #28a745;
            padding: 12px 30px;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-continue:hover {
            background: #28a745;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            text-decoration: none;
        }
        
        .free-ship-badge {
            background: #ffc107;
            color: #000;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .info-badge {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }
        
        .product-image-placeholder {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2em;
        }
    </style>
</head>
<body>
    <?php include 'includes/header_menu.php'; ?>
    
    <!-- Header -->
    <div class="cart-header">
        <div class="container text-center">
            <h1 class="mb-3">
                <i class="fa fa-shopping-cart"></i> Giỏ Hàng Của Bạn
            </h1>
            <p class="lead mb-0">Kiểm tra và hoàn tất đơn hàng trái cây tươi ngon</p>
        </div>
    </div>

    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-custom">
            <i class="fa fa-home"></i> 
            <a href="index.php">Trang chủ</a> / 
            <a href="products.php">Sản phẩm</a> / 
            <strong>Giỏ hàng</strong>
        </div>

        <?php if (empty($cart_items)): ?>
            <!-- Giỏ hàng trống -->
            <div class="empty-cart-box">
                <div class="empty-cart-icon">
                    <i class="fa fa-shopping-basket"></i>
                </div>
                <h3>Giỏ hàng của bạn đang trống</h3>
                <p class="text-muted">Khám phá các loại trái cây tươi ngon và thêm vào giỏ hàng nhé!</p>
                <a href="products.php" class="btn-shopping mt-4">
                    <i class="fa fa-leaf"></i> Mua Trái Cây Ngay
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Danh sách sản phẩm -->
                <div class="col-lg-8 mb-4">
                    <div class="cart-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="cart-title mb-0">
                                <i class="fa fa-list"></i> Danh Sách Sản Phẩm
                            </h2>
                            <span class="badge badge-success" style="font-size: 1em; padding: 10px 20px;">
                                <?php echo count($cart_items); ?> sản phẩm
                            </span>
                        </div>

                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="row align-items-center">
                                    <div class="col-md-2 col-3 mb-3 mb-md-0">
                                        <div class="product-image-placeholder">
                                            <i class="fa-solid fa-basket-shopping"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-9 mb-3 mb-md-0">
                                        <div class="product-name">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </div>
                                        <div class="product-price">
                                            <?php echo number_format($item['price']); ?>đ
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <small class="text-muted d-block mb-1">Số lượng:</small>
                                        <span class="badge badge-info" style="font-size: 1em; padding: 8px 15px;">
                                            1 kg
                                        </span>
                                    </div>
                                    <div class="col-md-2 col-6 text-right">
                                        <a href="cart-remove.php?id=<?php echo $item['id']; ?>" 
                                           class="btn-remove"
                                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                            <i class="fa fa-trash"></i>  Xóa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="mt-4">
                            <a href="products.php" class="btn-continue">
                                <i class="fa fa-arrow-left"></i> Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tóm tắt đơn hàng -->
                <div class="col-lg-4">
                    <div class="summary-box">
                        <h3 class="summary-title">
                            <i class="fa fa-calculator"></i> Tóm Tắt Đơn Hàng
                        </h3>

                        <?php if ($total >= 500000): ?>
                            <div class="text-center mb-3">
                                <span class="free-ship-badge">
                                    <i class="fa fa-truck"></i> MIỄN PHÍ VẬN CHUYỂN
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="summary-row">
                            <span><i class="fa fa-shopping-bag"></i> Tạm tính:</span>
                            <strong><?php echo number_format($total); ?>đ</strong>
                        </div>

                        <div class="summary-row">
                            <span><i class="fa fa-truck"></i> Vận chuyển:</span>
                            <strong>
                                <?php echo $shipping_fee == 0 ? 'Miễn phí' : number_format($shipping_fee).'đ'; ?>
                            </strong>
                        </div>

                        <?php if ($total < 500000): ?>
                            <div class="info-badge">
                                <small>
                                    <i class="fa fa-gift"></i> 
                                    Mua thêm <strong><?php echo number_format(500000 - $total); ?>đ</strong> 
                                    để được freeship!
                                </small>
                            </div>
                        <?php endif; ?>

                        <div class="summary-row total">
                            <span><i class="fa fa-money"></i> Tổng cộng:</span>
                            <span><?php echo number_format($final_total); ?>đ</span>
                        </div>

                        <a href="checkout.php" class="btn-checkout">
                            <i class="fa fa-credit-card"></i> THANH TOÁN NGAY
                        </a>

                        <div class="info-badge mt-3">
                            <i class="fa fa-shield"></i> Thanh toán an toàn<br>
                            <i class="fa fa-check-circle"></i> Đảm bảo chất lượng
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>