<?php
include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';
include_once '../includes/language.php';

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

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];
    
    if (empty($category_name)) {
        $error = t("category_name_cannot_be_empty");
    } else {
        // 检查是否与其他类别名称重复
        $checkStmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $checkStmt->bind_param("si", $category_name, $category_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = t("category_name_already_exists");
        } else {
            $sql = "UPDATE categories SET name = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $category_name, $category_id);
            
            if ($stmt->execute()) {
                $success = t("category_updated_successfully");
                // 更新$category变量以显示新名称
                $category['name'] = $category_name;
            } else {
                $error = t("error_updating_category") . $conn->error;
            }
        }
    }
}
?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= t('edit_category') ?></h2>
        <a href="categories.php" class="btn btn-secondary"><?= t('back') ?></a>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="edit_category.php?id=<?= $category_id ?>">
                <div class="mb-3">
                    <label for="category_name" class="form-label"><?= t('category_name') ?>:</label>
                    <input type="text" id="category_name" name="category_name" class="form-control" 
                           value="<?= htmlspecialchars($category['name']) ?>" required>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary"><?= t('update') ?> <?= t('category') ?></button>
                    <a href="categories.php" class="btn btn-secondary"><?= t('cancel') ?></a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>