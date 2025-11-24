<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cửa Hàng Trái Cây Tươi | Rau Củ Quả Sạch</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Andika' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin-bottom: 0;
            overflow-x: hidden;
        }
        
        /* Hero Banner */
        #hero-banner {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9), rgba(32, 201, 151, 0.9)),
                        url('https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=1600&h=800&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 150px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        #hero-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        }
        
        #banner_content {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        #banner_content h1 {
            font-family: 'Delius Swash Caps';
            font-size: 3em;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }
        
        #banner_content p {
            font-size: 1.3em;
            margin-bottom: 30px;
        }
        
        .btn-shop-now {
            background: #ffc107;
            color: #000;
            padding: 15px 50px;
            font-size: 1.2em;
            font-weight: bold;
            border: none;
            border-radius: 30px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
        }
        
        .btn-shop-now:hover {
            background: #ffb300;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(255, 193, 7, 0.6);
        }
        
        /* Section Title */
        .section-title {
            font-family: 'Delius Swash Caps';
            color: #28a745;
            font-size: 2.5em;
            margin: 50px 0 40px;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: #28a745;
            margin: 15px auto;
            border-radius: 2px;
        }
        
        /* Category Cards */
        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.4s;
            margin-bottom: 30px;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .category-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: all 0.4s;
        }
        
        .category-card:hover img {
            transform: scale(1.1);
        }
        
        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            padding: 20px;
            transition: all 0.4s;
        }
        
        .category-card:hover .category-overlay {
            background: linear-gradient(to top, rgba(40, 167, 69, 0.9) 0%, rgba(40, 167, 69, 0.7) 100%);
        }
        
        .category-title {
            color: white;
            font-size: 1.5em;
            font-weight: bold;
            margin: 0;
            font-family: 'Delius Swash Caps';
        }
        
        /* Features Section */
        .features-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 60px 0;
            margin: 50px 0;
        }
        
        .feature-box {
            text-align: center;
            padding: 30px;
            transition: all 0.3s;
        }
        
        .feature-box:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2em;
            color: white;
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.3);
        }
        
        .feature-box h4 {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            padding: 60px 0;
            color: white;
        }
        
        .stat-box {
            text-align: center;
            padding: 20px;
        }
        
        .stat-number {
            font-size: 3em;
            font-weight: bold;
            font-family: 'Delius Swash Caps';
        }
        
        .stat-label {
            font-size: 1.1em;
            margin-top: 10px;
        }
        
        /* Testimonial Section */
        .testimonial-section {
            padding: 60px 0; 
            margin-bottom: 200px;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        
        .testimonial-text {
            font-style: italic;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            font-weight: bold;
            color: #28a745;
        }
        
        .stars {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <!--Header-->
    <?php
    include 'includes/header_menu.php';
    include 'includes/check-if-added.php';
    ?>
    <!--Header ends-->
    
    <!-- Hero Banner -->
    <div id="hero-banner">
        <div class="container">
            <!-- Thông báo lỗi/thành công -->
            <?php if (isset($_GET['errorl'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 10px; box-shadow: 0 5px 20px rgba(220,53,69,0.3);" role="alert">
                    <strong><i class="fa fa-exclamation-circle"></i> Lỗi đăng nhập!</strong><br>
                    <?php echo htmlspecialchars($_GET['errorl']); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-warning alert-dismissible fade show" style="border-radius: 10px; box-shadow: 0 5px 20px rgba(255,193,7,0.3);" role="alert">
                    <strong><i class="fa fa-exclamation-triangle"></i> Lỗi đăng ký!</strong><br>
                    <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="mx-auto p-5 text-white" id="banner_content" style="border-radius: 15px; max-width: 700px;">
                <h1><i class="fa fa-leaf"></i> Trái Cây Tươi Ngon</h1>
                <p>Rau củ quả sạch - An toàn cho sức khỏe<br>
                <strong>Giảm giá đến 30%</strong> cho đơn hàng đầu tiên!</p>
                <a href="products.php" class="btn btn-shop-now">
                    <i class="fa fa-shopping-basket"></i> Mua Sắm Ngay
                </a>
            </div>
        </div>
    </div>
    
    <!-- Category Section -->
    <div class="container">
        <h2 class="section-title">
            <i class="fa fa-star"></i> Danh Mục Sản Phẩm
        </h2>
        
        <div class="row">
            <div class="col-6 col-md-3">
                <a href="products.php#fruits" style="text-decoration: none;">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=400&h=280&fit=crop" alt="Trái cây">
                        <div class="category-overlay">
                            <h3 class="category-title">
                                <i class="fa-solid fa-lemon"></i> Trái Cây
                            </h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="products.php#vegetables" style="text-decoration: none;">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&h=280&fit=crop" alt="Rau củ">
                        <div class="category-overlay">
                            <h3 class="category-title">
                                <i class="fa fa-leaf"></i> Rau Củ
                            </h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="products.php#organic" style="text-decoration: none;">
                    <div class="category-card">
                        <img src="https://www.news-medical.net/images/news/ImageForNews_790438_17264499742454448.jpg" alt="Organic">
                        <div class="category-overlay">
                            <h3 class="category-title">
                                <i class="fa fa-certificate"></i> Organic
                            </h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="products.php#combo" style="text-decoration: none;">
                    <div class="category-card">
                        <img src="https://tamfruit.vn/wp-content/uploads/2024/07/hop-trai-cay-qua-tang.jpg" alt="Combo">
                        <div class="category-overlay">
                            <h3 class="category-title">
                                <i class="fa fa-gift"></i> Combo Tiết Kiệm
                            </h3>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="features-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa fa-truck"></i>
                        </div>
                        <h4>Giao Hàng Nhanh</h4>
                        <p class="text-muted">Trong vòng 2 giờ</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa fa-shield"></i>
                        </div>
                        <h4>100% Tươi Sạch</h4>
                        <p class="text-muted">Cam kết chất lượng</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa fa-refresh"></i>
                        </div>
                        <h4>Đổi Trả Dễ Dàng</h4>
                        <p class="text-muted">Trong 24 giờ</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fa fa-percent"></i>
                        </div>
                        <h4>Giá Tốt Nhất</h4>
                        <p class="text-muted">Khuyến mãi hàng tuần</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <div class="stat-number">5000+</div>
                        <div class="stat-label">Khách Hàng Hài Lòng</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Sản Phẩm Tươi Ngon</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Năm Kinh Nghiệm</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Hỗ Trợ Khách Hàng</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Testimonials -->
    <div class="testimonial-section">
        <div class="container">
            <h2 class="section-title">
                <i class="fa fa-comments"></i> Khách Hàng Nói Gì Về Chúng Tôi
            </h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="stars mb-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "Trái cây rất tươi và ngon! Giao hàng nhanh, đúng giờ. Tôi sẽ mua thường xuyên hơn."
                        </p>
                        <div class="testimonial-author">- Chị Lan Anh, Quận 1</div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="stars mb-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "Rau củ organic chất lượng cao, giá cả hợp lý. Nhân viên tư vấn rất nhiệt tình."
                        </p>
                        <div class="testimonial-author">- Anh Minh, Quận 3</div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="stars mb-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "Cửa hàng uy tín, sản phẩm đa dạng. Giao hàng trong 2 giờ, rất tiện lợi!"
                        </p>
                        <div class="testimonial-author">- Chị Hương, Quận 7</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--footer -->
    <?php include 'includes/footer.php'; ?>
    <!--footer end-->

</body>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('[data-toggle="popover"]').popover();
});

$(document).ready(function() {
    if(window.location.href.indexOf('#login') != -1) {
        $('#login').modal('show');
    }
});
</script>

<?php if (isset($_GET['error'])) {
    $z = $_GET['error'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
    $('#signup').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";
}?>
    
<?php if (isset($_GET['errorl'])) {
    $z = $_GET['errorl'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
    $('#login').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";
}?>

</html>