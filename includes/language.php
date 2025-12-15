<?php
/**
 * Language translation functions
 */

// Initialize language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'zh'; // Default to Chinese
}

// Language translations
function get_translations($lang) {
    $translations = [
        'zh' => [
            // Navigation
            'help_center' => '帮助中心',
            'notifications' => '通知',
            'my_orders' => '我的订单',
            'cart' => '购物车',
            'login' => '登录',
            'register' => '注册',
            'logout' => '退出',
            'my_profile' => '我的资料',
            'search' => '搜索',
            'search_placeholder' => '搜索商品...',
            
            // Homepage
            'welcome_title' => '欢迎来到我们的电商平台',
            'welcome_subtitle' => '发现最好的商品，享受优质的购物体验',
            'featured_products' => '精选商品',
            'browse_latest_products' => '浏览最新上架的商品',
            'view_products' => '查看商品',
            'product_categories' => '商品类别',
            'find_by_category' => '按类别查找心仪商品',
            'view_categories' => '查看类别',
            'account_management' => '账户管理',
            'manage_account_orders' => '管理个人信息和订单',
            'my_account' => '我的账户',
            'login_account' => '登录账户',
            
            // Login Page
            'login_title' => '用户登录',
            'email_address' => '邮箱地址',
            'password' => '密码',
            'remember_me' => '记住我',
            'forgot_password' => '忘记密码',
            'no_account' => '没有账户',
            'register_here' => '在此注册',
            
            // Register Page
            'register_title' => '用户注册',
            'name' => '姓名',
            'confirm_password' => '确认密码',
            'phone_number' => '电话号码',
            'have_account' => '已有账户',
            'login_here' => '在此登录',
            'sign_up' => '注册',
            'all_fields_required' => '所有字段都是必填项',
            'invalid_email_format' => '邮箱格式不正确',
            'invalid_phone_number' => '电话号码格式不正确',
            'passwords_do_not_match' => '密码不匹配',
            'account_already_registered' => '该账户已注册',
            'database_insert_failed' => '数据库插入失败: ',
            'account_registered_successfully' => '账户注册成功！您现在可以登录了。',
            'enter_your_name' => '请输入您的姓名',
            'enter_your_email' => '请输入您的邮箱',
            'enter_your_password' => '请输入您的密码',
            'confirm_your_password' => '请确认您的密码',
            'enter_phone_number' => '请输入电话号码',
            
            // Products Page
            'products' => '商品',
            'product_list' => '商品列表',
            'image' => '图片',
            'product' => '商品',
            'category' => '类别',
            'description' => '描述',
            'price' => '价格',
            'stock' => '库存',
            'actions' => '操作',
            'edit' => '编辑',
            'delete' => '删除',
            'add' => '添加',
            'all_categories' => '所有类别',
            'sort_by_price' => '按价格排序',
            'low_to_high' => '低 → 高',
            'high_to_low' => '高 → 低',
            'delete_confirm_product' => '确定要删除这个商品吗？',
            'edit_product' => '编辑商品',
            'product_name' => '商品名称',
            'select_category' => '选择类别',
            'image_upload_failed' => '图片上传失败',
            'product_added_successfully' => '商品添加成功！',
            'product_updated_successfully' => '产品更新成功！',
            'error_updating_product' => '更新产品时出错: ',
            'current_image' => '当前图片',
            'change_image' => '更换图片',
            
            // Categories Page
            'categories' => '类别',
            'category_list' => '类别列表',
            'add_new_category' => '添加新类别',
            'category_name' => '类别名称',
            'delete_confirm_category' => '确定要删除这个类别吗？',
            'category_name_cannot_be_empty' => '类别名称不能为空',
            'error_adding_category' => '添加类别时出错: ',
            'category' => '类别',
            'category_name_already_exists' => '该类别名称已存在',
            'category_updated_successfully' => '类别更新成功！',
            'error_updating_category' => '更新类别时出错: ',
            'edit_category' => '编辑类别',
            
            // Users Page
            'users' => '用户',
            'user_list' => '用户列表',
            'username' => '用户名',
            'email' => '邮箱',
            'phone' => '电话',
            'role' => '角色',
            'status' => '状态',
            'created_at' => '创建时间',
            'delete_confirm_user' => '确定要删除这个用户吗？',
            'edit_user' => '编辑用户',
            'name_and_email_required' => '姓名和邮箱不能为空',
            'email_already_used' => '该邮箱已被其他用户使用',
            'user_updated_successfully' => '用户信息更新成功！',
            'error_updating_user' => '更新用户信息时出错: ',
            'customer' => '客户',
            'admin' => '管理员',
            'active' => '激活',
            'inactive' => '未激活',
            'user' => '用户',
            
            // Form Actions
            'save' => '保存',
            'cancel' => '取消',
            'update' => '更新',
            'back' => '返回',
            
            // Messages
            'success' => '成功',
            'error' => '错误',
            'warning' => '警告',
        ],
        
        'en' => [
            // Navigation
            'help_center' => 'Help Center',
            'notifications' => 'Notifications',
            'my_orders' => 'My Orders',
            'cart' => 'Cart',
            'login' => 'Login',
            'register' => 'Register',
            'logout' => 'Logout',
            'my_profile' => 'My Profile',
            'search' => 'Search',
            'search_placeholder' => 'Search products...',
            
            // Homepage
            'welcome_title' => 'Welcome to Our E-commerce Platform',
            'welcome_subtitle' => 'Discover the best products and enjoy premium shopping experience',
            'featured_products' => 'Featured Products',
            'browse_latest_products' => 'Browse our latest products',
            'view_products' => 'View Products',
            'product_categories' => 'Product Categories',
            'find_by_category' => 'Find products by category',
            'view_categories' => 'View Categories',
            'account_management' => 'Account Management',
            'manage_account_orders' => 'Manage personal info and orders',
            'my_account' => 'My Account',
            'login_account' => 'Login to Account',
            
            // Login Page
            'login_title' => 'User Login',
            'email_address' => 'Email Address',
            'password' => 'Password',
            'remember_me' => 'Remember Me',
            'forgot_password' => 'Forgot Password',
            'no_account' => 'No account',
            'register_here' => 'Register here',
            
            // Register Page
            'register_title' => 'User Registration',
            'name' => 'Name',
            'confirm_password' => 'Confirm Password',
            'phone_number' => 'Phone Number',
            'have_account' => 'Already have an account',
            'login_here' => 'Login here',
            'sign_up' => 'Sign Up',
            'all_fields_required' => 'All fields are required',
            'invalid_email_format' => 'Invalid email format',
            'invalid_phone_number' => 'Invalid phone number format',
            'passwords_do_not_match' => 'Passwords do not match',
            'account_already_registered' => 'Account already registered',
            'database_insert_failed' => 'Database insert failed: ',
            'account_registered_successfully' => 'Account registered successfully! You can now login.',
            'enter_your_name' => 'Enter your name',
            'enter_your_email' => 'Enter your email',
            'enter_your_password' => 'Enter your password',
            'confirm_your_password' => 'Confirm your password',
            'enter_phone_number' => 'Enter phone number',
            
            // Products Page
            'products' => 'Products',
            'product_list' => 'Product List',
            'image' => 'Image',
            'product' => 'Product',
            'category' => 'Category',
            'description' => 'Description',
            'price' => 'Price',
            'stock' => 'Stock',
            'actions' => 'Actions',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'add' => 'Add',
            'all_categories' => 'All Categories',
            'sort_by_price' => 'Sort by Price',
            'low_to_high' => 'Low → High',
            'high_to_low' => 'High → Low',
            'delete_confirm_product' => 'Are you sure you want to delete this product?',
            'edit_product' => 'Edit Product',
            'product_name' => 'Product Name',
            'select_category' => 'Select Category',
            'image_upload_failed' => 'Image upload failed',
            'product_added_successfully' => 'Product added successfully!',
            'product_updated_successfully' => 'Product updated successfully!',
            'error_updating_product' => 'Error updating product: ',
            'current_image' => 'Current Image',
            'change_image' => 'Change Image',
            
            // Categories Page
            'categories' => 'Categories',
            'category_list' => 'Category List',
            'add_new_category' => 'Add New Category',
            'category_name' => 'Category Name',
            'delete_confirm_category' => 'Are you sure you want to delete this category?',
            'category_name_cannot_be_empty' => 'Category name cannot be empty',
            'error_adding_category' => 'Error adding category: ',
            'category' => 'Category',
            'category_name_already_exists' => 'Category name already exists',
            'category_updated_successfully' => 'Category updated successfully!',
            'error_updating_category' => 'Error updating category: ',
            'edit_category' => 'Edit Category',
            
            // Users Page
            'users' => 'Users',
            'user_list' => 'User List',
            'username' => 'Username',
            'email' => 'Email',
            'phone' => 'Phone',
            'role' => 'Role',
            'status' => 'Status',
            'created_at' => 'Created At',
            'delete_confirm_user' => 'Are you sure you want to delete this user?',
            'edit_user' => 'Edit User',
            'name_and_email_required' => 'Name and email are required',
            'email_already_used' => 'Email is already used by another user',
            'user_updated_successfully' => 'User information updated successfully!',
            'error_updating_user' => 'Error updating user information: ',
            'customer' => 'Customer',
            'admin' => 'Admin',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'user' => 'User',
            
            // Form Actions
            'save' => 'Save',
            'cancel' => 'Cancel',
            'update' => 'Update',
            'back' => 'Back',
            
            // Messages
            'success' => 'Success',
            'error' => 'Error',
            'warning' => 'Warning',
        ]
    ];
    
    return $translations[$lang] ?? $translations['zh'];
}

// Get translated text
function t($key) {
    $lang = $_SESSION['lang'] ?? 'zh';
    $translations = get_translations($lang);
    return $translations[$key] ?? $key;
}

// Get current language
function get_current_language() {
    return $_SESSION['lang'] ?? 'zh';
}

// Get language direction (not used in this project but good to have)
function get_language_direction() {
    $rtl_languages = ['ar', 'he', 'fa']; // Right-to-left languages
    return in_array(get_current_language(), $rtl_languages) ? 'rtl' : 'ltr';
}
?>