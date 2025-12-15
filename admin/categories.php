<?php

include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';
include_once '../includes/language.php';

// 显示成功消息
$success_message = $_SESSION['success_message'] ?? '';
if ($success_message) {
    unset($_SESSION['success_message']); // 清除消息以免重复显示
}

$sql = "SELECT * FROM categories";
$result = $conn->query($sql);

?>

<div class = 'content-wrapper'>
    <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div>
        <h2><?= t('category_list') ?></h2>
    </div>
    <div>
        <a href="add_category.php" class="btn btn-primary"><?= t('add_new_category') ?></a>
    </div>
    <div class="category-list">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th><?= t('category_name') ?></th>
                    <th><?= t('actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?= $row["name"]; ?></td>
                        <td>
                            <a href="edit_category.php?id=<?= $row['id']; ?>" class="btn btn-secondary"><?= t('edit') ?></a>
                            <a href="delete_category.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('<?= t('delete_confirm_category') ?>');"><?= t('delete') ?></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>


    </div>
</div>