<?php

include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';  
include_once '../includes/language.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];

    if(empty($category_name)) {
        $error = t("category_name_cannot_be_empty");
    }else{
        $sql = "INSERT INTO categories (name) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
        if($stmt->affected_rows > 0) {
            header("Location: categories.php");
            exit();
        } else {
            $error = t("error_adding_category") . $conn->error;      
        }
    }
}
?>
<div class = 'content-wrapper'>
    <div>
        <h2><?= t('add_new_category') ?></h2>
    </div>
    <div><?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?></div>
    <div>
        <form method="POST" action="add_category.php">
            <div class="form-group">
                <label for="category_name"><?= t('category_name') ?>:</label>
                <input type="text" id="category_name" name="category_name" class="form-control" required>
                <button type="submit" class="btn btn-primary"><?= t('add') ?> <?= t('category') ?></button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='categories.php'"><?= t('cancel') ?></button>
            </div>
        </form>

    </div>
</div>