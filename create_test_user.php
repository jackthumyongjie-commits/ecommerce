<?php
// 创建测试用户脚本

include 'config/db.php';

// 测试用户信息
$name = "Test User";
$email = "test@example.com";
$password = "123456"; // 测试密码
$phone = "0123456789";
$is_admin = 0; // 0表示普通用户，1表示管理员

// 检查用户是否已存在
$checkSQL = "SELECT * FROM users WHERE email = ?";
$checkStmt = $conn->prepare($checkSQL);
$checkStmt->bind_param('s', $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo "测试用户已存在：<br>";
    echo "邮箱: test@example.com<br>";
    echo "密码: 123456<br>";
} else {
    // 创建密码哈希
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
    
    // 插入新用户 (适应当前表结构)
    $insertSQL = "INSERT INTO users (`name`,`email`,`password`,`phone`,`is_admin`,`created_at`) 
                    VALUES (?,?,?,?,?,NOW())";
    $insertStmt = $conn->prepare($insertSQL);
    $insertStmt->bind_param("ssssi", $name, $email, $hashedPass, $phone, $is_admin);
    
    if ($insertStmt->execute()) {
        echo "测试用户创建成功！<br>";
        echo "邮箱: test@example.com<br>";
        echo "密码: 123456<br>";
    } else {
        echo "创建测试用户时出错: " . $conn->error;
    }
}

echo "<br><a href='login.php'>点击这里前往登录页面</a>";

$conn->close();
?>