<?php
include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';

// 获取类别ID
$category_id = $_GET['id'] ?? null;

if (!$category_id) {
    header("Location: categories.php");
    exit();
}

// 获取类别信息
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();

if (!$category) {
    header("Location: categories.php");
    exit();
}

// 检查该类别下是否有产品
$productCheckStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
$productCheckStmt->bind_param("i", $category_id);
$productCheckStmt->execute();
$productResult = $productCheckStmt->get_result();
$productCount = $productResult->fetch_assoc()['count'];

// 处理删除请求
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($productCount > 0) {
        $error = "无法删除该类别，因为还有 {$productCount} 个产品属于此类别。请先删除这些产品或将它们移动到其他类别。";
    } else {
        // 开始事务
        $conn->begin_transaction();
        
        try {
            // 删除类别
            $deleteStmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $deleteStmt->bind_param("i", $category_id);
            $deleteStmt->execute();
            
            // 提交事务
            $conn->commit();
            
            // 设置成功消息
            $_SESSION['success_message'] = "类别删除成功！";
            header("Location: categories.php");
            exit();
        } catch (Exception $e) {
            // 回滚事务
            $conn->rollback();
            
            $error = "删除类别时出错: " . $e->getMessage();
        }
    }
}

?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>删除类别</h2>
        <a href="categories.php" class="btn btn-secondary">返回类别列表</a>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <div class="alert alert-warning">
                <h5>确认删除</h5>
                <?php if ($productCount > 0): ?>
                    <p class="text-danger">警告：该类别下还有 <?= $productCount ?> 个产品。删除此类别前必须先处理这些产品。</p>
                <?php else: ?>
                    <p>您确定要删除以下类别吗？此操作无法撤销。</p>
                <?php endif; ?>
                
                <dl class="row">
                    <dt class="col-sm-3">类别名称:</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($category['name']) ?></dd>
                </dl>
            </div>
            
            <form method="POST" action="delete_category.php?id=<?= $category_id ?>">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <?php if ($productCount > 0): ?>
                        <button type="submit" class="btn btn-danger" disabled>无法删除 (有产品关联)</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('确定要删除此类别吗？此操作无法撤销！')">确认删除</button>
                    <?php endif; ?>
                    <a href="categories.php" class="btn btn-secondary">取消</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>