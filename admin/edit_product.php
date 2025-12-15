<?php
include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';
include_once '../includes/language.php';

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

// 获取所有类别
$categoryStmt = $conn->prepare("SELECT * FROM categories");
$categoryStmt->execute();
$categories = $categoryStmt->get_result();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $category_id = $_POST['category'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    // 处理图片上传
    $image_path = $product['image_URL']; // 默认保持原图片
    
    if (!empty($_FILES['image']['name'])) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = "../uploads/products/";
        
        // 确保上传目录存在
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = 'uploads/products/' . $filename;
        } else {
            $error = t("image_upload_failed");
        }
    }
    
    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image_URL=? WHERE id=?");
        $stmt->bind_param("issdisi", $category_id, $product_name, $description, $price, $stock, $image_path, $product_id);
        
        if ($stmt->execute()) {
            $success = t("product_updated_successfully");
            // 重新获取产品信息以显示更新后的内容
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
        } else {
            $error = t("error_updating_product") . $conn->error;
        }
    }
}
?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= t('edit_product') ?></h2>
        <a href="products.php" class="btn btn-secondary"><?= t('back') ?></a>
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
            <form action="edit_product.php?id=<?= $product_id ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="category_id" class="form-label"><?= t('category') ?>:</label>
                    <select class="form-control" name="category" id="category_id" required>
                        <option value="">-- <?= t('select_category') ?> --</option>
                        <?php 
                        mysqli_data_seek($categories, 0); // 重置结果集指针
                        while ($cat = $categories->fetch_assoc()) : ?>
                            <option value="<?= $cat['id']?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                <?= $cat['name']?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="product_name" class="form-label"><?= t('product_name') ?>:</label>
                    <input type="text" id="product_name" name="product_name" class="form-control" 
                           value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label"><?= t('description') ?>:</label>
                    <textarea id="description" name="description" class="form-control" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="price" class="form-label"><?= t('price') ?>:</label>
                    <input type="number" step="0.01" id="price" name="price" class="form-control" 
                           value="<?= $product['price'] ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="stock" class="form-label"><?= t('stock') ?>:</label>
                    <input type="number" id="stock" name="stock" class="form-control" 
                           value="<?= $product['stock'] ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="current_image" class="form-label"><?= t('current_image') ?>:</label>
                    <?php if ($product['image_URL']): ?>
                        <div class="mb-2">
                            <img src="../<?= $product['image_URL'] ?>" alt="<?= t('current_image') ?>" 
                                 style="max-width: 200px; max-height: 200px;">
                        </div>
                    <?php endif; ?>
                    <label for="image" class="form-label"><?= t('change_image') ?>:</label>
                    <input type="file" id="image" name="image" class="form-control">
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary"><?= t('update') ?> <?= t('product') ?></button>
                    <a href="products.php" class="btn btn-secondary"><?= t('cancel') ?></a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>