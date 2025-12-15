<?php 
include 'includes/head.php'; 
include 'includes/header.php'; 
?>

<style>
    .feature-card {
        transition: transform 0.3s ease;
        height: 100%;
    }
    
    .feature-card:hover {
        transform: scale(1.05);
    }
    
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
        border-radius: 10px;
    }
    
    @media (max-width: 576px) {
        .hero-section {
            padding: 1.5rem 0;
        }
        
        .feature-card {
            margin-bottom: 1rem;
        }
        
        .display-4 {
            font-size: 2rem;
        }
        
        .lead {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 768px) {
        .display-4 {
            font-size: 2.5rem;
        }
    }
</style>

<div class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4"><?= t('welcome_title') ?></h1>
                <p class="lead"><?= t('welcome_subtitle') ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card feature-card text-center shadow">
                <div class="card-body py-4">
                    <i class="bi bi-phone fs-1 text-primary mb-3"></i>
                    <h5 class="card-title"><?= t('featured_products') ?></h5>
                    <p class="card-text"><?= t('browse_latest_products') ?></p>
                    <a href="admin/products.php" class="btn btn-outline-primary btn-sm"><?= t('view_products') ?></a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card feature-card text-center shadow">
                <div class="card-body py-4">
                    <i class="bi bi-tags fs-1 text-success mb-3"></i>
                    <h5 class="card-title"><?= t('product_categories') ?></h5>
                    <p class="card-text"><?= t('find_by_category') ?></p>
                    <a href="admin/categories.php" class="btn btn-outline-success btn-sm"><?= t('view_categories') ?></a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card feature-card text-center shadow">
                <div class="card-body py-4">
                    <i class="bi bi-person fs-1 text-info mb-3"></i>
                    <h5 class="card-title"><?= t('account_management') ?></h5>
                    <p class="card-text"><?= t('manage_account_orders') ?></p>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="admin/users.php" class="btn btn-outline-info btn-sm"><?= t('my_account') ?></a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-info btn-sm"><?= t('login_account') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>