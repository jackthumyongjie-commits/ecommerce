<?php
// Include language functions
include_once 'language.php';
?>

<!-- Header partial (assumes `includes/head.php` was included earlier) -->

<!-- ────────────────────────────────────── -->
<!-- 🔶 TOP BAR -->
<!-- ────────────────────────────────────── -->
<div class="top-bar">
  <div class="container d-flex justify-content-between align-items-center">
  
    <!-- Left -->
    <div>
      <a href="#"><?= t('help_center') ?></a> |
      <!-- Language Switcher -->
      <?php 
      // Handle language switch
      if (isset($_GET['lang'])) {
          $_SESSION['lang'] = $_GET['lang'];
          // Redirect to same page without lang parameter
          $current_url = strtok($_SERVER["REQUEST_URI"], '?');
          header("Location: $current_url");
          exit();
      }
      
      // Define language texts
      $lang_texts = [
          'zh' => ['switch' => 'English', 'lang_code' => 'en'],
          'en' => ['switch' => '中文', 'lang_code' => 'zh']
      ];
      
      $current_lang = $_SESSION['lang'] ?? 'zh';
      $switch_lang = $lang_texts[$current_lang]['lang_code'];
      $switch_text = $lang_texts[$current_lang]['switch'];
      ?>
      <a href="?lang=<?= $switch_lang ?>"><?= $switch_text ?></a>
    </div>
    
    <!-- Right -->
    <div class="d-flex align-items-center">
    
      <a href="#"><?= t('notifications') ?></a> |
      <a href="#"><?= t('my_orders') ?></a> |
      <a href="cart.php"><?= t('cart') ?></a> |
      
      <!-- User status -->
      <?php if (isset($_SESSION['user'])): ?>
        <div class="dropdown d-inline position-relative ms-2">
          <a href="#" class="dropdown-toggle text-white" role="button" data-bs-toggle="dropdown">
            👋 <?= htmlspecialchars(is_array($_SESSION['user']) ? $_SESSION['user']['name'] ?? 'User' : $_SESSION['user']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php"><?= t('my_profile') ?></a></li>
            <li><a class="dropdown-item" href="../logout.php"><?= t('logout') ?></a></li>
          </ul>
        </div>
      <?php else: ?>
        <a class="ms-2" href="login.php"><?= t('login') ?></a>
        |
        <a href="register.php"><?= t('register') ?></a>
      <?php endif; ?>
      
    </div>
  </div>
</div>


<!-- ────────────────────────────────────── -->
<!-- 🔶 MAIN NAV (Logo + Search + Cart) -->
<!-- ────────────────────────────────────── -->
<nav class="main-nav">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
  
    <!-- Logo -->
    <div class="logo">
      <a href="index.php" class="text-dark text-decoration-none">
          <i class="bi bi-shop fs-1"></i>
      </a>
    </div>
    
    <!-- Search -->
    <form class="d-flex flex-grow-1 mx-3 search-bar" action="search.php" method="get">
      <input type="search" class="form-control" name="q" placeholder="<?= t('search_placeholder') ?>" required>
      <button type="submit" class="btn"><?= t('search') ?></button>
    </form>
    
    <!-- Cart -->
    <a href="cart.php" class="cart-btn">
      🛒 <span>0</span>
    </a>
    
  </div>
</nav>

<!-- footer will include Bootstrap JS and close body/html -->