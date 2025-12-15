<?php
include_once "config/db.php";
include_once "includes/language.php";

$error = "";
$success = "";

try{
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_pass'];
        $phone = $_POST['phone'];

        if(empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($phone)){
            throw new Exception(t("all_fields_required"));
        }

        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            throw new Exception(t("invalid_email_format"));
        }

        if (!preg_match('/^(011[0-9]{8}|01[0-9][0-9]{7})$/', $phone)) {
            throw new Exception(t("invalid_phone_number"));
        }

        if($password !== $confirm_password){
            throw new Exception (t("passwords_do_not_match"));
        }

        $checkSQL = "SELECT * FROM users WHERE email = ?";
        $checkStmt = $conn->prepare($checkSQL);
        $checkStmt->bind_param('s',$email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if($checkStmt->num_rows > 0){
            throw new Exception(t("account_already_registered"));
        }

        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $role = "customer";
        $status = "active";

        $insertSQL = "INSERT INTO users (`name`,`email`,`password`,`phone`,`role`,`status`,`created_at`) 
                        VALUES (?,?,?,?,?,?,NOW())";
        $insertSQL = $conn->prepare($insertSQL);
        $insertSQL->bind_param("ssssss", $name,$email,$hashedPass,$phone,$role,$status);

        if(!$insertSQL->execute()){
            throw new Exception (t("database_insert_failed") . $conn->error);
        }

        $success = t("account_registered_successfully");
    }
}catch(Exception $e){
    $error = $e->getMEssage();

    $logMsg = "[". date('Y-m-d H:i:s')."] REGISTER ERROR: " .$error." | Email: ".($email ?? '-')."\n";
    file_put_contents('error_log.txt', $logMsg, FILE_APPEND);
}

?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
    body {
        background-color: #f8f9fa;
    }
    
    .register-container {
        max-width: 500px;
        margin: 50px auto;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    
    .register-title {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }
    
    .btn-primary:hover {
        background-color: #0069d9;
        border-color: #0062cc;
    }
</style>

<div class="register-container">
    <h2 class="register-title"><?= t('register_title') ?></h2>

    <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="mb-3">
            <label class="form-label"><?= t('name') ?></label>
            <input type="text" name="name" class="form-control" placeholder="<?= t('enter_your_name') ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><?= t('email_address') ?></label>
            <input type="email" name="email" class="form-control" placeholder="<?= t('enter_your_email') ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><?= t('password') ?></label>
            <input type="password" name="password" class="form-control" placeholder="<?= t('enter_your_password') ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><?= t('confirm_password') ?></label>
            <input type="password" name="confirm_pass" class="form-control" placeholder="<?= t('confirm_your_password') ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><?= t('phone_number') ?></label>
            <input type="text" name="phone" class="form-control" placeholder="<?= t('enter_phone_number') ?>" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary"><?= t('sign_up') ?></button>
        </div>
    </form>
    
    <div class="text-center mt-3">
        <p><?= t('have_account') ?>? <a href="login.php"><?= t('login_here') ?></a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>