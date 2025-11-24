<?php
require ("includes/common.php");
session_start();

// GIỮ NGUYÊN LOGIC CŨ
$email = $_POST['lemail'];
$email = mysqli_real_escape_string($con, $email);

$password = $_POST['lpassword'];
$password = mysqli_real_escape_string($con, $password);
$password = md5($password);

$query = "SELECT id,email_id,password from users where email_id='".$email."' and password='".$password."'";
$result = mysqli_query($con, $query);
$num = mysqli_num_rows($result);

if($num == 0){
    $m = "Email hoặc mật khẩu không đúng!";
    header('location: index.php?errorl='.$m);
} else {
    $row = mysqli_fetch_array($result);
    $_SESSION['email'] = $row['email_id'];
    $_SESSION['user_id'] = $row['id'];
    
    // Thông báo đăng nhập thành công
    $_SESSION['login_success'] = "Đăng nhập thành công! Chào mừng bạn trở lại.";
    header('location: products.php');
}
?>