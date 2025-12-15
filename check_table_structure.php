<?php
// 检查表结构的脚本

include 'config/db.php';

echo "检查 users 表结构:\n";

$result = $conn->query('DESCRIBE users');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "字段: " . $row['Field'] . " | 类型: " . $row['Type'] . " | Null: " . $row['Null'] . " | Key: " . $row['Key'] . " | Default: " . $row['Default'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>