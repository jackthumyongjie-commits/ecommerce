<?php

include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';
include_once '../includes/language.php';

$category = $conn->query("SELECT * FROM categories");

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $category_id = $_POST['category'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image_path = null;

    if(!empty($_FILES['image']['name'])){
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = "../uploads/products/". $filename;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_dir)){
            $image_path = 'uploads/products/' . $filename;
        }else{
            $error = t("image_upload_failed");
        }
    }

    if($error === ""){
        $stmt = $conn->prepare("INSERT INTO products (`category_id`,`name`,`description`,`price`,`stock`, `image_URL`) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("issdis",$category_id,$product_name,$description,$price,$stock,$image_path);
        $stmt->execute();
        if($stmt->affected_rows > 0){
            $success = t("product_added_successfully");
        }else{
            $error = t("error") . $conn->error;
        }
    }
}

?>

<div class = 'content-wrapper'>
    <div>
        <h2><?= t('add') ?> <?= t('product') ?></h2>
    </div>
    <div>
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"   "><?= $success ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert""><?= $error ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>  
            </div>
        <?php endif; ?>
    </div>
  
    <div>
        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <div>
                    <label for="category_id"><?= t('category') ?>:</label>
                    <select class="form-control" name="category" id="category_id">
                        <option value=""> -- <?= t('select_category') ?> --</option>
                        <?php while ($cat = $category->fetch_assoc()) : ?>
                            <option value="<?= $cat['id']?>"><?= $cat['name']?></option>
                        <?php endwhile;?>
                    </select>
                </div>
                <div>
                    <label for="product_name"><?= t('product_name') ?>:</label>
                    <input type="text" id="product_name" name="product_name" class="form-control" required>
                </div>
                <div>
                    <label for="description"><?= t('description') ?>:</label>
                    <textarea id="description" name="description" class="form-control" required></textarea>
                </div>
                <div>
                    <label for="price"><?= t('price') ?>:</label>
                    <input type="number" step="0.01" id="price" name="price" class="form-control" required>
                </div>
                   <div>
                    <label for="Stock"><?= t('stock') ?>:</label>
                    <input type="number" id="stock" name="stock" class="form-control" required>
                </div>
                <div>
                    <label for="image"><?= t('image') ?>:</label>
                    <input type="file" id="image" name="image" class="form-control" required>
                </div><br>
                <div>
                    <button type="submit" class="btn btn-primary"><?= t('add') ?> <?= t('product') ?></button>
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='products.php'"><?= t('cancel') ?></button>
                </div>
                
            </div>
        </form>
    </div>
</div>