<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Đẹp - Buôn Trái Cây</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .footer {
            background: linear-gradient(135deg, #2e7d32 0%, #4caf50 100%);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 2rem;
            
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .footer-section h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #ffeb3b;
        }
        
        .footer-section p {
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s, padding-left 0.3s;
            display: flex;
            align-items: center;
        }
        
        .footer-links a i {
            margin-right: 8px;
            font-size: 0.9rem;
        }
        
        .footer-links a:hover {
            color: #ffeb3b;
            padding-left: 5px;
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        
        .contact-item i {
            margin-right: 10px;
            font-size: 1.2rem;
            color: #ffeb3b;
            width: 20px;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: #ffeb3b;
            color: #2e7d32;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-bottom p {
            margin-bottom: 0.5rem;
        }
        
        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .payment-methods i {
            font-size: 2rem;
            color: #e0e0e0;
        }
        
        @media (max-width: 768px) {
            .footer-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .footer-section h3 {
                font-size: 1.3rem;
            }
        }
    </style>    
</head>
<body>
    <div class="main-content">
        <h1></h1>
        <p>Nội dung chính</p>
    </div>
    
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Về Chúng Tôi</h3>
                <p>Buôn Trái Cây là đơn vị chuyên cung cấp các loại trái cây tươi ngon, chất lượng cao với giá cả hợp lý nhất.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Liên Kết Nhanh</h3>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Trang Chủ</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Sản Phẩm</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Giới Thiệu</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Liên Hệ</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Thông Tin Liên Hệ</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Đường Trái Cây, Quận 1, TP.HCM</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+84 012 345 6789</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@buontraicay.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Thứ 2 - Chủ Nhật: 7:00 - 22:00</span>
                    </div>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Đăng Ký Nhận Tin</h3>
                <p>Đăng ký để nhận thông tin khuyến mãi và sản phẩm mới nhất từ chúng tôi.</p>
                <form class="subscribe-form">
                    <div style="display: flex; margin-top: 1rem;">
                        <input type="email" placeholder="Nhập email của bạn" style="flex: 1; padding: 10px; border: none; border-radius: 4px 0 0 4px;">
                        <button type="submit" style="background: #ffeb3b; color: #2e7d32; border: none; padding: 0 15px; border-radius: 0 4px 4px 0; cursor: pointer;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
    </footer>
</body>
</html>