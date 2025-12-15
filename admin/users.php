<?php

include 'admin_header.php';
include_once '../includes/language.php';

$sql = "SELECT `id`,`name`,`email`,`phone`,`role`,`status`,`created_at` FROM `users` ORDER BY created_at DESC";
$result = $conn->query($sql); 
?>

<!-- PAGE CONTENT -->
<div class="content-wrapper">
    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= t('username') ?></th>
                        <th><?= t('email') ?></th>
                        <th><?= t('phone') ?></th>
                        <th><?= t('role') ?></th>
                        <th><?= t('status') ?></th>
                        <th><?= t('created_at') ?></th>
                        <th><?= t('actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['role']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-secondary"><?= t('edit') ?></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>


</div>