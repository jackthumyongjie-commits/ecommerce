<?php
include_once '../config/db.php';
include_once 'admin_header.php';
include_once 'admin_auth.php';
include_once '../includes/language.php';

// 获取用户ID
$user_id = $_GET['id'] ?? null;

if (!$user_id) {
    header("Location: users.php");
    exit();
}

// 获取用户信息
$stmt = $conn->prepare("SELECT id, name, email, phone, role, status FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: users.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    // 验证输入
    if (empty($name) || empty($email)) {
        $error = t("name_and_email_required");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = t("invalid_email_format");
    } else {
        // 检查邮箱是否已被其他用户使用
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkStmt->bind_param("si", $email, $user_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = t("email_already_used");
        } else {
            // 更新用户信息
            $updateStmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, role = ?, status = ? WHERE id = ?");
            $updateStmt->bind_param("sssssi", $name, $email, $phone, $role, $status, $user_id);
            
            if ($updateStmt->execute()) {
                $success = t("user_updated_successfully");
                // 更新$user变量以显示新信息
                $user['name'] = $name;
                $user['email'] = $email;
                $user['phone'] = $phone;
                $user['role'] = $role;
                $user['status'] = $status;
            } else {
                $error = t("error_updating_user") . $conn->error;
            }
        }
    }
}
?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= t('edit_user') ?></h2>
        <a href="users.php" class="btn btn-secondary"><?= t('back') ?></a>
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
            <form method="POST" action="edit_user.php?id=<?= $user_id ?>">
                <div class="mb-3">
                    <label for="name" class="form-label"><?= t('name') ?>:</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label"><?= t('email') ?>:</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label"><?= t('phone') ?>:</label>
                    <input type="text" id="phone" name="phone" class="form-control" 
                           value="<?= htmlspecialchars($user['phone']) ?>">
                </div>
                
                <div class="mb-3">
                    <label for="role" class="form-label"><?= t('role') ?>:</label>
                    <select id="role" name="role" class="form-control">
                        <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>><?= t('customer') ?></option>
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>><?= t('admin') ?></option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label"><?= t('status') ?>:</label>
                    <select id="status" name="status" class="form-control">
                        <option value="active" <?= $user['status'] == 'active' ? 'selected' : '' ?>><?= t('active') ?></option>
                        <option value="inactive" <?= $user['status'] == 'inactive' ? 'selected' : '' ?>><?= t('inactive') ?></option>
                    </select>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary"><?= t('update') ?> <?= t('user') ?></button>
                    <a href="users.php" class="btn btn-secondary"><?= t('cancel') ?></a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>