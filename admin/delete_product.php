<?php
include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';

// 获取产品ID
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    header("Location: products.php");
    exit();
}

// 获取产品信息
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit();
}

// 处理删除请求
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 开始事务
    $conn->begin_transaction();
    
    try {
        // 删除产品
        $deleteStmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $deleteStmt->bind_param("i", $product_id);
        $deleteStmt->execute();
        
        // 提交事务
        $conn->commit();
        
        // 设置成功消息
        $_SESSION['success_message'] = "产品删除成功！";
        header("Location: products.php");
        exit();
    } catch (Exception $e) {
        // 回滚事务
        $conn->rollback();
        
        $error = "删除产品时出错: " . $e->getMessage();
    }
}

?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>删除产品</h2>
        <a href="products.php" class="btn btn-secondary">返回产品列表</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="alert alert-warning">
                <h5>确认删除</h5>
                <p>您确定要删除以下产品吗？此操作无法撤销。</p>
                
                <dl class="row">
                    <dt class="col-sm-3">产品名称:</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($product['name']) ?></dd>
                    
                    <dt class="col-sm-3">描述:</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($product['description']) ?></dd>
                    
                    <dt class="col-sm-3">价格:</dt>
                    <dd class="col-sm-9">RM <?= number_format($product['price'], 2) ?></dd>
                    
                    <dt class="col-sm-3">库存:</dt>
                    <dd class="col-sm-9"><?= $product['stock'] ?></dd>
                </dl>
            </div>
            
            <form method="POST" action="delete_product.php?id=<?= $product_id ?>">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('确定要删除此产品吗？此操作无法撤销！')">确认删除</button>
                    <a href="products.php" class="btn btn-secondary">取消</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>