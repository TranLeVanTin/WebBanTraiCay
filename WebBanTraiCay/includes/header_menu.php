<?php
// Include common.php nếu chưa có
if (!isset($con)) {
    require_once(__DIR__ . '/common.php');
}

// Đếm số lượng sản phẩm trong giỏ hàng
$cart_count = 0;
if (isset($_SESSION['user_id']) && isset($con)) {
    $user_id = $_SESSION['user_id'];
    $count_query = "SELECT COUNT(*) as total FROM users_products WHERE user_id='$user_id' AND status='Added to cart'";
    $count_result = mysqli_query($con, $count_query);
    if ($count_result) {
        $count_row = mysqli_fetch_assoc($count_result);
        $cart_count = $count_row['total'];
    }
}
?>
<style>
.navbar {
    padding: 15px 0;
    transition: all 0.3s;
}

.navbar-brand {
    font-size: 1.5em;
    font-weight: bold;
}

.nav-link {
    font-size: 1.05em;
    margin: 0 5px;
    transition: all 0.3s;
}

.nav-link:hover {
    color: #ffc107 !important;
    transform: translateY(-2px);
}

.cart-badge {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #ffc107;
    color: #000;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75em;
    font-weight: bold;
    animation: bounce 0.5s;
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.cart-link {
    position: relative;
}
</style>

<!--Navigation bar start-->
<nav class="navbar fixed-top navbar-expand-sm navbar-dark" style="background-color:rgba(0,0,0,0.75); backdrop-filter: blur(10px);">
    <div class="container">
        <a href="index.php" class="navbar-brand" style="font-family: 'Delius Swash Caps'">
            <i class="fa fa-leaf"></i> Buôn Trái Cây
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="nav navbar-nav">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        <i class="fa fa-home"></i> Trang Chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a href="products.php" class="nav-link">
                        <i class="fa fa-shopping-basket"></i> Sản Phẩm
                    </a>
                </li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link">
                        <i class="fa fa-info-circle"></i> Về Chúng Tôi
                    </a>
                </li>
                <?php if (isset($_SESSION['email'])): ?>
                <li class="nav-item cart-link">
                    <a href="cart.php" class="nav-link">
                        <i class="fa fa-shopping-cart"></i> Giỏ Hàng
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <?php if (isset($_SESSION['email'])): ?>
                <ul class="nav navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" data-placement="bottom" data-toggle="popover" 
                           data-trigger="hover" data-content="<?php echo $_SESSION['email']; ?>">
                            <i class="fa fa-user-circle"></i> 
                            <?php echo explode('@', $_SESSION['email'])[0]; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logout_script.php" class="nav-link">
                            <i class="fa fa-sign-out"></i> Đăng Xuất
                        </a>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="nav navbar-nav ml-auto">
                    <li class="nav-item">
                        <a href="#signup" class="nav-link" data-toggle="modal">
                            <i class="fa fa-user-plus"></i> Đăng Ký
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#login" class="nav-link" data-toggle="modal">
                            <i class="fa fa-sign-in"></i> Đăng Nhập
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<!--navigation bar end-->

<!--Login Modal-->
<div class="modal fade" id="login">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background-color:rgba(255,255,255,0.98); border-radius: 15px;">
            <div class="modal-header" style="border-bottom: 2px solid #28a745;">
                <h5 class="modal-title">
                    <i class="fa fa-sign-in"></i> Đăng Nhập
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="login_script.php" method="post">
                    <div class="form-group">
                        <label for="email"><i class="fa fa-envelope"></i> Email:</label>
                        <input type="email" class="form-control" name="lemail" 
                               placeholder="Nhập email của bạn" required>
                    </div>
                    <div class="form-group">
                        <label for="pwd"><i class="fa fa-lock"></i> Mật khẩu:</label>
                        <input type="password" class="form-control" name="lpassword" 
                               placeholder="Nhập mật khẩu" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label for="remember" class="form-check-label">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" name="Submit">
                        <i class="fa fa-sign-in"></i> Đăng Nhập
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="#" style="color: #28a745;">Quên mật khẩu?</a>
                </div>
            </div>
            <div class="modal-footer">
                <p class="mr-auto">Chưa có tài khoản? 
                    <a href="#signup" data-toggle="modal" data-dismiss="modal" style="color: #28a745; font-weight: bold;">
                        Đăng ký ngay
                    </a>
                </p>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!--Signup Modal-->
<div class="modal fade" id="signup">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background-color:rgba(255,255,255,0.98); border-radius: 15px;">
            <div class="modal-header" style="border-bottom: 2px solid #28a745;">
                <h5 class="modal-title">
                    <i class="fa fa-user-plus"></i> Đăng Ký Tài Khoản
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="signup_script.php" method="post">
                    <div class="form-group">
                        <label for="email"><i class="fa fa-envelope"></i> Email:</label>
                        <input type="email" class="form-control" name="eMail" 
                               placeholder="Nhập email" required>
                        <?php if(isset($_GET['error'])): ?>
                            <span class='text-danger'><?php echo $_GET['error']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="pwd"><i class="fa fa-lock"></i> Mật khẩu:</label>
                        <input type="password" class="form-control" name="password" 
                               placeholder="Tạo mật khẩu" required>
                        <small class="form-text text-muted">Tối thiểu 6 ký tự</small>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label><i class="fa fa-user"></i> Họ:</label>
                            <input type="text" class="form-control" name="firstName" 
                                   placeholder="Nhập họ" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label><i class="fa fa-user"></i> Tên:</label>
                            <input type="text" class="form-control" name="lastName" 
                                   placeholder="Nhập tên">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fa fa-phone"></i> Số điện thoại:</label>
                        <input type="tel" class="form-control" name="phone" 
                               placeholder="Nhập số điện thoại">
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label for="terms" class="form-check-label">
                            Tôi đồng ý với <a href="#" style="color: #28a745;">điều khoản sử dụng</a>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" name="Submit">
                        <i class="fa fa-user-plus"></i> Đăng Ký
                    </button>
                </form>
            </div>
            <div class="modal-footer">
                <p class="mr-auto">Đã có tài khoản? 
                    <a href="#login" data-toggle="modal" data-dismiss="modal" style="color: #28a745; font-weight: bold;">
                        Đăng nhập
                    </a>
                </p>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>