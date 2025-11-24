<?php
session_start();
require("includes/common.php");

// Lấy tham số tìm kiếm và lọc
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';

// Query sản phẩm
$query = "SELECT * FROM products WHERE 1=1";

if ($search) {
    $query .= " AND name LIKE '%$search%'";
}

// Lọc theo danh mục (dựa vào giá để phân loại tạm)
if ($category == 'fruits') {
    $query .= " AND id BETWEEN 1 AND 4";
} elseif ($category == 'vegetables') {
    $query .= " AND id BETWEEN 5 AND 8";
} elseif ($category == 'local') {
    $query .= " AND id BETWEEN 9 AND 12";
} elseif ($category == 'combo') {
    $query .= " AND id BETWEEN 13 AND 16";
}

// Sắp xếp
if ($sort == 'price_asc') {
    $query .= " ORDER BY price ASC";
} elseif ($sort == 'price_desc') {
    $query .= " ORDER BY price DESC";
} elseif ($sort == 'name') {
    $query .= " ORDER BY name ASC";
}

$result = mysqli_query($con, $query);
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản Phẩm | Cửa Hàng Trái Cây Tươi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Delius+Swash+Caps' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f8f9fa;
            padding-bottom: 50px;
        }
        
        .products-hero {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 60px 0 40px;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.3);
            margin-top: 40px;
        }
        
        .products-hero h1 {
            font-family: 'Delius Swash Caps';
            font-size: 2.5em;
        }
        
        /* Search & Filter Bar */
        .filter-bar {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            border-radius: 25px;
            padding: 12px 50px 12px 20px;
            border: 2px solid #28a745;
        }
        
        .search-box button {
            position: absolute;
            right: 5px;
            top: 4px;
            background: #28a745;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 30px;
            color: white;
        }
        
        .filter-select {
            border-radius: 10px;
            padding: 10px;
            border: 2px solid #e9ecef;
        }
        
        .filter-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .category-title {
            font-family: 'Delius Swash Caps';
            color: #28a745;
            font-size: 1.5em;
            margin: 30px 0 20px;
            padding-left: 20px;
            border-left: 5px solid #28a745;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .product-image {
            position: relative;
            overflow: hidden;
            height: 250px;
            background: #f8f9fa;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.4s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.1);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
        }
        
        .product-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-name {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: #28a745;
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .btn-add-cart {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-top: auto;
        }
        
        .btn-add-cart:hover {
            background: #218838;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
            text-decoration: none;
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .no-products i {
            font-size: 80px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .result-count {
            color: #6c757d;
            margin-bottom: 20px;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <?php
    include 'includes/header_menu.php';
    include 'includes/check-if-added.php';
    ?>
    
    <div class="products-hero">
        <div class="container text-center">
            <h1><i class="fa fa-shopping-basket"></i> Sản Phẩm Tươi Ngon</h1>
            <p class="lead">Tìm kiếm và chọn lựa sản phẩm yêu thích</p>
        </div>
    </div>
    
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="filter-bar">
            <form method="GET" action="products.php" id="filterForm">
                <div class="row align-items-end">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <label><i class="fa fa-search"></i> Tìm kiếm sản phẩm:</label>
                        <div class="search-box">
                            <input type="text" 
                                   class="form-control" 
                                   name="search" 
                                   placeholder="Nhập tên sản phẩm..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-6 mb-3 mb-md-0">
                        <label><i class="fa fa-filter"></i> Danh mục:</label>
                        <select name="category" class="form-control filter-select" onchange="this.form.submit()">
                            <option value="all" <?php echo $category == 'all' ? 'selected' : ''; ?>>Tất cả</option>
                            <option value="fruits" <?php echo $category == 'fruits' ? 'selected' : ''; ?>>Trái cây nhập khẩu</option>
                            <option value="vegetables" <?php echo $category == 'vegetables' ? 'selected' : ''; ?>>Rau củ organic</option>
                            <option value="local" <?php echo $category == 'local' ? 'selected' : ''; ?>>Trái cây nội địa</option>
                            <option value="combo" <?php echo $category == 'combo' ? 'selected' : ''; ?>>Combo tiết kiệm</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 col-6 mb-3 mb-md-0">
                        <label><i class="fa fa-sort"></i> Sắp xếp:</label>
                        <select name="sort" class="form-control filter-select" onchange="this.form.submit()">
                            <option value="default" <?php echo $sort == 'default' ? 'selected' : ''; ?>>Mặc định</option>
                            <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Giá: Thấp → Cao</option>
                            <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Giá: Cao → Thấp</option>
                            <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Tên A-Z</option>
                        </select>
                    </div>
                    
                    <div class="col-md-1 text-right">
                        <a href="products.php" class="btn btn-secondary" title="Xóa bộ lọc">
                            <i class="fa fa-refresh"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Result Count -->
        <div class="result-count">
            <i class="fa fa-check-circle text-success"></i> 
            Tìm thấy <strong><?php echo count($products); ?></strong> sản phẩm
            <?php if ($search): ?>
                cho từ khóa "<strong><?php echo htmlspecialchars($search); ?></strong>"
            <?php endif; ?>
        </div>
        
        <?php if (empty($products)): ?>
            <!-- No Products Found -->
            <div class="no-products">
                <i class="fa fa-frown-o"></i>
                <h3>Không tìm thấy sản phẩm</h3>
                <p class="text-muted">Vui lòng thử lại với từ khóa khác hoặc xóa bộ lọc</p>
                <a href="products.php" class="btn btn-success mt-3">
                    <i class="fa fa-refresh"></i> Xem tất cả sản phẩm
                </a>
            </div>
        <?php else: ?>
            <!-- Products Grid -->
            <div class="row">
                <?php 
                $images = [
                    1 => 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=400&h=250&fit=crop',
                    2 => 'https://cayvahoa.net/wp-content/uploads/2017/01/cay-goc-nho-ninh-thuan-2.jpg',
                    3 => 'https://tfruit.com.vn/wp-content/uploads/2022/08/cam-uc-vitor.jpg',
                    4 => 'https://sakos.vn/wp-content/uploads/2023/05/mot-ngay-tuyet-voi-tai-vuon-dau-tay-da-lat-5-1.jpg',
                    5 => 'https://cdn.tgdd.vn/Files/2017/10/26/1036030/rau-xa-lach-cong-dung-va-cach-phan-biet-cac-loai-xa-lach-202103091554489051.jpg',
                    6 => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=400&h=250&fit=crop',
                    7 => 'https://sasaki.com.vn/wp-content/uploads/2023/10/cong-dung-cua-ca-rot-01.png',
                    8 => 'https://media.istockphoto.com/id/147060621/vi/anh/broccoli.jpg?s=612x612&w=0&k=20&c=pedLD7-sN99N_qjTARRqRITeOLN3ediFhZzk1fj0OsM=',
                    9 => 'https://cdn.tgdd.vn/2020/10/CookProduct/1-1200x676-46.jpg',
                    10 => 'https://gap.org.vn/wp-content/uploads/2022/09/Thanhlong-Gaplibrary1.jpg',
                    11 => 'https://buoidaxanh.com/uploads/images/buoi-huu-co/buoi-da-xanh.png',
                    12 => 'https://upload.wikimedia.org/wikipedia/commons/4/40/Watermelons.jpg',
                    13 => 'https://tamfruit.vn/wp-content/uploads/2024/07/hop-trai-cay-qua-tang.jpg',
                    14 => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQNKrBUkTZyh0iEIeMJlhgfWt9-sFFQhWhAAw&s',
                    15 => 'https://product.hstatic.net/1000282430/product/hamper690_c6adf9e30ac94280996f147a17539d34_grande.jpg',
                    16 => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9B_tTmpfbEAAUgdsMMU9j4ym0MXLTNNS4uQ&s'
                ];
                
                foreach ($products as $product): 
                    $product_id = $product['id'];
                    $img_src = isset($images[$product_id]) ? $images[$product_id] : 'https://via.placeholder.com/400x250';
                ?>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php if ($product['price'] > 100000): ?>
                                    <span class="product-badge">HOT</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-content">
                                <h6 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h6>
                                <div class="product-price"><?php echo number_format($product['price']); ?>đ</div>
                                <div class="product-unit"><i class="fa fa-balance-scale"></i> /kg</div>
                                
                                <?php if (!isset($_SESSION['email'])): ?>
                                    <a href="index.php#login" class="btn-add-cart" style="background: #ffc107; color: #000;">
                                        <i class="fa fa-sign-in"></i> Đăng nhập để mua
                                    </a>
                                <?php else: ?>
                                    <?php if (check_if_added_to_cart($product_id)): ?>
                                        <a href="#" class="btn-add-cart" style="background: #6c757d; cursor: not-allowed;" disabled>
                                            <i class="fa fa-check"></i> Đã thêm vào giỏ
                                        </a>
                                    <?php else: ?>
                                        <a href="cart-add.php?id=<?php echo $product_id; ?>" class="btn-add-cart">
                                            <i class="fa fa-cart-plus"></i> Thêm vào giỏ
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>