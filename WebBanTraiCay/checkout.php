<?php
session_start();
require("includes/common.php");

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: products.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin giỏ hàng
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

// Nếu giỏ hàng trống
if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

$shipping_fee = $total > 500000 ? 0 : 30000;
$final_total = $total + $shipping_fee;

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $payment_method = mysqli_real_escape_string($con, $_POST['payment_method']);
    $note = mysqli_real_escape_string($con, $_POST['note']);
    
    // Cập nhật trạng thái đơn hàng
    $update_query = "UPDATE users_products SET status='Confirmed' 
                     WHERE user_id='$user_id' AND status='Added to cart'";
    
    if (mysqli_query($con, $update_query)) {
        $_SESSION['order_success'] = true;
        $_SESSION['order_details'] = [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'total' => $final_total
        ];
        header('Location: success.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán | Cửa Hàng Trái Cây Tươi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
            padding-bottom: 100px;
        }
        
        .checkout-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 50px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.3);
            margin-top: 40px;
        }
        
        .checkout-header h1 {
            font-family: 'Delius Swash Caps';
            font-size: 2.5em;
        }
        
        .checkout-container {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-title {
            color: #28a745;
            font-family: 'Delius Swash Caps';
            font-size: 1.6em;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #28a745;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 2px solid #e9ecef;
        }
        
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .payment-option {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: #28a745;
            background: #f8f9fa;
        }
        
        .payment-option input[type="radio"] {
            margin-right: 15px;
            transform: scale(1.3);
        }
        
        .payment-option.selected {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.1);
        }
        
        .order-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }
        
        .order-item {
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-total {
            font-size: 1.5em;
            font-weight: bold;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid white;
        }
        
        .btn-place-order {
            background: #ffc107;
            color: #000;
            border: none;
            padding: 18px;
            font-size: 1.3em;
            font-weight: bold;
            border-radius: 10px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-place-order:hover {
            background: #ffb300;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e9ecef;
            z-index: 0;
        }
        
        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .step-icon {
            width: 40px;
            height: 40px;
            background: white;
            border: 3px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        
        .step.active .step-icon {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }
        
        .step.completed .step-icon {
            background: #20c997;
            border-color: #20c997;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'includes/header_menu.php'; ?>
    
    <!-- Header -->
    <div class="checkout-header">
        <div class="container text-center">
            <h1><i class="fa fa-credit-card"></i> Thanh Toán Đơn Hàng</h1>
            <p class="lead">Vui lòng điền đầy đủ thông tin để hoàn tất đơn hàng</p>
        </div>
    </div>
    
    <div class="container">
        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step completed">
                <div class="step-icon"><i class="fa fa-shopping-cart"></i></div>
                <small>Giỏ hàng</small>
            </div>
            <div class="step active">
                <div class="step-icon"><i class="fa fa-credit-card"></i></div>
                <small>Thanh toán</small>
            </div>
            <div class="step">
                <div class="step-icon"><i class="fa fa-check"></i></div>
                <small>Hoàn tất</small>
            </div>
        </div>
        
        <form method="POST" action="">
            <div class="row">
                <!-- Form nhập thông tin -->
                <div class="col-lg-7 mb-4">
                    <!-- Thông tin giao hàng -->
                    <div class="checkout-container">
                        <h3 class="section-title">
                            <i class="fa fa-map-marker"></i> Thông Tin Giao Hàng
                        </h3>
                        
                        <div class="form-group">
                            <label><i class="fa fa-user"></i> Họ và tên người nhận: *</label>
                            <input type="text" class="form-control" name="name" 
                                   placeholder="Nhập họ tên đầy đủ" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><i class="fa fa-phone"></i> Số điện thoại: *</label>
                                <input type="tel" class="form-control" name="phone" 
                                       placeholder="0912345678" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label><i class="fa fa-envelope"></i> Email:</label>
                                <input type="email" class="form-control" 
                                       value="<?php echo $_SESSION['email']; ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fa fa-home"></i> Địa chỉ giao hàng: *</label>
                            <textarea class="form-control" name="address" rows="3" 
                                      placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" 
                                      required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fa fa-sticky-note"></i> Ghi chú đơn hàng:</label>
                            <textarea class="form-control" name="note" rows="2" 
                                      placeholder="Ví dụ: Giao giờ hành chính, gọi trước 15 phút..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Phương thức thanh toán -->
                    <div class="checkout-container">
                        <h3 class="section-title">
                            <i class="fa fa-credit-card"></i> Phương Thức Thanh Toán
                        </h3>
                        
                        <div class="payment-option" onclick="selectPayment(this, 'cod')">
                            <label class="mb-0 d-flex align-items-center">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div>
                                    <strong style="font-size: 1.1em;">
                                        <i class="fa fa-money" style="color: #28a745;"></i> 
                                        Thanh toán khi nhận hàng (COD)
                                    </strong>
                                    <p class="mb-0 mt-1 text-muted">
                                        <small>Thanh toán bằng tiền mặt khi nhận hàng</small>
                                    </p>
                                </div>
                            </label>
                        </div>
                        
                        <div class="payment-option" onclick="selectPayment(this, 'bank')">
                            <label class="mb-0 d-flex align-items-center">
                                <input type="radio" name="payment_method" value="bank">
                                <div>
                                    <strong style="font-size: 1.1em;">
                                        <i class="fa fa-bank" style="color: #007bff;"></i> 
                                        Chuyển khoản ngân hàng
                                    </strong>
                                    <p class="mb-0 mt-1 text-muted">
                                        <small>MB Bank - 1234567890 - Nguyễn Văn A</small>
                                    </p>
                                </div>
                            </label>
                        </div>
                        
                        <div class="payment-option" onclick="selectPayment(this, 'momo')">
                            <label class="mb-0 d-flex align-items-center">
                                <input type="radio" name="payment_method" value="momo">
                                <div>
                                    <strong style="font-size: 1.1em;">
                                        <i class="fa fa-mobile" style="color: #d82d8b;"></i> 
                                        Ví MoMo
                                    </strong>
                                    <p class="mb-0 mt-1 text-muted">
                                        <small>Thanh toán qua ví điện tử MoMo</small>
                                    </p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Tóm tắt đơn hàng -->
                <div class="col-lg-5">
                    <div class="order-summary">
                        <h3 style="font-family: 'Delius Swash Caps'; margin-bottom: 25px; text-align: center;">
                            <i class="fa fa-shopping-bag"></i> Đơn Hàng Của Bạn
                        </h3>
                        
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="order-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <br><small>Số lượng: 1</small>
                                        </div>
                                        <strong><?php echo number_format($item['price']); ?>đ</strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid rgba(255,255,255,0.3);">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tạm tính:</span>
                                <strong><?php echo number_format($total); ?>đ</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Phí vận chuyển:</span>
                                <strong>
                                    <?php echo $shipping_fee == 0 ? 'Miễn phí' : number_format($shipping_fee).'đ'; ?>
                                </strong>
                            </div>
                        </div>
                        
                        <div class="order-total">
                            <div class="d-flex justify-content-between">
                                <span>Tổng cộng:</span>
                                <span><?php echo number_format($final_total); ?>đ</span>
                            </div>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn-place-order">
                            <i class="fa fa-check-circle"></i> ĐẶT HÀNG NGAY
                        </button>
                        
                        <div style="text-align: center; margin-top: 20px; padding: 15px; background: rgba(255,255,255,0.2); border-radius: 10px;">
                            <small>
                                <i class="fa fa-shield"></i> Thanh toán an toàn & bảo mật<br>
                                <i class="fa fa-truck"></i> Giao hàng trong 2-4 giờ
                            </small>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="cart.php" style="color: white; text-decoration: underline;">
                                <i class="fa fa-arrow-left"></i> Quay lại giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <script>
        function selectPayment(element, method) {
            // Remove selected class from all
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('selected');
            });
            // Add selected class
            element.classList.add('selected');
            // Check radio button
            element.querySelector('input[type="radio"]').checked = true;
        }
        
        // Set initial selected
        document.querySelector('.payment-option').classList.add('selected');
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const phone = document.querySelector('input[name="phone"]').value;
            if (!/^[0-9]{10,11}$/.test(phone)) {
                e.preventDefault();
                alert('Vui lòng nhập số điện thoại hợp lệ (10-11 số)');
                return false;
            }
        });
    </script>
</body>
</html>