<?php
require ("includes/common.php");
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Về Chúng Tôi | Cửa Hàng Trái Cây Tươi Sạch</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
  <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
  <link href='https://fonts.googleapis.com/css?family=Andika' rel='stylesheet'>
  <link rel="stylesheet" href="style.css">
  <style>
    .hero-section {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 60px 0;
      color: white;
      margin-bottom: 50px;
      margin-top: 40px;
    }
    .section-title {
      color: #28a745;
      font-weight: bold;
      margin-bottom: 20px;
      font-family: 'Delius Swash Caps';
    }
    .feature-box {
      padding: 30px;
      border-radius: 10px;
      background: #f8f9fa;
      margin-bottom: 30px;
      transition: transform 0.3s;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .feature-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .feature-icon {
      font-size: 48px;
      color: #28a745;
      margin-bottom: 20px;
    }
    .about-img {
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .contact-form {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .stats-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .stats-number {
      font-size: 48px;
      font-weight: bold;
      color: #28a745;
    }
    .btn-success-custom {
      background: #28a745;
      border: none;
      padding: 12px 40px;
      font-weight: bold;
      transition: all 0.3s;
    }
    .btn-success-custom:hover {
      background: #218838;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40,167,69,0.3);
    }
  </style>
</head>
<body style="overflow-x:hidden; padding-bottom:100px;">
  <?php include 'includes/header_menu.php'; ?>
  
  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container text-center">
      <h1 class="display-4 font-weight-bold">Về Chúng Tôi</h1>
      <p class="lead">Mang đến sản phẩm tươi ngon, an toàn cho sức khỏe gia đình bạn</p>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container mt-5">
    <div class="row justify-content-around align-items-center mb-5">
      <div class="col-md-6 mb-4">
        <h2 class="section-title">
          <i class="fa fa-leaf"></i> Chúng Tôi Là Ai?
        </h2>
        <p class="text-justify">
          Chúng tôi là cửa hàng chuyên cung cấp <strong>trái cây tươi, rau củ quả sạch</strong> với cam kết 
          100% nguồn gốc rõ ràng, an toàn vệ sinh thực phẩm. Với hơn 10 năm kinh nghiệm trong ngành, 
          chúng tôi tự hào là đối tác tin cậy của hàng ngàn gia đình.
        </p>
        <p class="text-justify">
          Tất cả sản phẩm đều được chọn lọc kỹ càng từ các vùng trồng uy tín, đảm bảo độ tươi ngon 
          và giá trị dinh dưỡng cao nhất. Chúng tôi cam kết mang đến trải nghiệm mua sắm tuyệt vời 
          với dịch vụ giao hàng nhanh chóng, tận tâm.
        </p>
        <div class="mt-4">
          <p><i class="fa fa-check-circle text-success"></i> 100% Trái cây nhập khẩu & nội địa tươi ngon</p>
          <p><i class="fa fa-check-circle text-success"></i> Rau củ organic, VietGAP chứng nhận</p>
          <p><i class="fa fa-check-circle text-success"></i> Giá cả hợp lý, minh bạch</p>
          <p><i class="fa fa-check-circle text-success"></i> Giao hàng nhanh trong 2 giờ</p>
        </div>
      </div>
      <div class="col-md-5 mb-4">
        <img src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=600&h=400&fit=crop" 
             class="img-fluid about-img" alt="Fresh Fruits and Vegetables">
      </div>
    </div>

    <!-- Stats Section -->
    <div class="row mb-5">
      <div class="col-md-3 col-6 mb-3">
        <div class="stats-box">
          <div class="stats-number">10+</div>
          <p class="text-muted">Năm Kinh Nghiệm</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stats-box">
          <div class="stats-number">5000+</div>
          <p class="text-muted">Khách Hàng</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stats-box">
          <div class="stats-number">200+</div>
          <p class="text-muted">Sản Phẩm</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stats-box">
          <div class="stats-number">100%</div>
          <p class="text-muted">Hài Lòng</p>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="row mb-5">
      <div class="col-12 text-center mb-4">
        <h2 class="section-title">Tại Sao Chọn Chúng Tôi?</h2>
      </div>
      
      <div class="col-md-4 mb-4">
        <div class="feature-box text-center">
          <div class="feature-icon">
            <i class="fa fa-truck"></i>
          </div>
          <h4 class="font-weight-bold">Giao Hàng Nhanh</h4>
          <p class="text-muted">
            Giao hàng trong vòng 2 giờ khu vực nội thành. Đảm bảo sản phẩm luôn tươi ngon khi đến tay bạn.
          </p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-box text-center">
          <div class="feature-icon">
            <i class="fa fa-shield"></i>
          </div>
          <h4 class="font-weight-bold">An Toàn & Sạch</h4>
          <p class="text-muted">
            Cam kết 100% nguồn gốc rõ ràng, có chứng nhận VietGAP, organic. Không chất bảo quản, thuốc trừ sâu.
          </p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-box text-center">
          <div class="feature-icon">
            <i class="fa fa-headphones"></i>
          </div>
          <h4 class="font-weight-bold">Hỗ Trợ 24/7</h4>
          <p class="text-muted">
            Đội ngũ tư vấn nhiệt tình, sẵn sàng hỗ trợ bạn mọi lúc khi cần thiết. Hotline: 0123-456-789
          </p>
        </div>
      </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row mb-5">
      <div class="col-md-6 mb-4">
        <div class="feature-box">
          <h3 class="section-title">
            <i class="fa fa-bullseye"></i> Sứ Mệnh
          </h3>
          <p class="text-justify">
            Mang đến cho mọi gia đình những sản phẩm trái cây, rau củ quả tươi ngon, an toàn nhất 
            với giá cả hợp lý. Chúng tôi tin rằng sức khỏe của bạn chính là ưu tiên hàng đầu.
          </p>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="feature-box">
          <h3 class="section-title">
            <i class="fa fa-eye"></i> Tầm Nhìn
          </h3>
          <p class="text-justify">
            Trở thành chuỗi cửa hàng trái cây, rau củ sạch hàng đầu Việt Nam, được khách hàng 
            tin tưởng và lựa chọn vì chất lượng và dịch vụ xuất sắc.
          </p>
        </div>
      </div>
    </div>
  </div>

  
  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function () {
      $('[data-toggle="popover"]').popover();
      
      if (window.location.href.indexOf('#login') != -1) {
        $('#login').modal('show');
      }
      
      // Smooth scroll
      $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
          event.preventDefault();
          $('html, body').stop().animate({
            scrollTop: target.offset().top - 100
          }, 1000);
        }
      });
    });
  </script>
  
  <?php 
  if(isset($_GET['error'])){ 
    $z = $_GET['error']; 
    echo "<script type='text/javascript'>
      $(document).ready(function(){
        $('#signup').modal('show');
      });
    </script>"; 
    echo "<script type='text/javascript'>alert('".$z."')</script>";
  } 
  ?>
  
  <?php 
  if(isset($_GET['errorl'])){ 
    $z = $_GET['errorl']; 
    echo "<script type='text/javascript'>
      $(document).ready(function(){
        $('#login').modal('show');
      });
    </script>"; 
    echo "<script type='text/javascript'>alert('".$z."')</script>";
  } 
  ?>
</body>
</html>