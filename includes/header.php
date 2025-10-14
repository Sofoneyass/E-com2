<?php
// Initialize cart count safely
$cartItemsCount = function_exists('getCartItemsCount') ? getCartItemsCount() : 0;
$cartTotal = function_exists('getCartTotal') ? getCartTotal() : 0;
?>
<header class="main-header">
    <!-- Announcement Bar -->
    <div class="announcement-bar">
        <div class="announcement-content">
            <span>🎁 Free shipping on orders over $50! Use code: LUMINOVA20</span>
            <div class="announcement-close">×</div>
        </div>
    </div>

    <!-- Main Nav -->
    <nav class="navbar">
        <div class="nav-container">
            <!-- Logo -->
            <div class="nav-logo">
                <a href="index.php" class="logo-link">
                    <i class="fas fa-gem"></i>
                    <span>Luminova</span>
                </a>
            </div>

            <!-- Navigation -->
            <div class="nav-menu">
                <a href="index.php" class="nav-link active">Home</a>
                <div class="nav-link dropdown">
                    Shop <i class="fas fa-chevron-down"></i>
                    <div class="dropdown-menu">
                        <?php $categories = getMainCategories(); ?>
                        <?php foreach($categories as $category): ?>
                            <a href="category.php?id=<?= $category['id'] ?>"><?= $category['name'] ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="about.php" class="nav-link">About</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </div>

            <!-- Actions -->
            <div class="nav-actions">
                <!-- Search -->
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search...">
                </div>

                <!-- Theme Toggle -->
                <button class="action-btn theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>

                <!-- Cart -->
                <div class="cart-icon">
                    <a href="cart.php" class="action-btn">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?= $cartItemsCount ?></span>
                    </a>
                </div>

                <!-- User -->
                <div class="user-menu">
                    <?php if (isLoggedIn()): ?>
                        <div class="user-btn">
                            <i class="fas fa-user"></i>
                            <div class="user-dropdown">
                                <a href="profile.php">Profile</a>
                                <a href="orders.php">Orders</a>
                                <?php if (isAdmin()): ?>
                                    <a href="admin/dashboard.php">Admin</a>
                                <?php endif; ?>
                                <a href="logout.php">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="login.php" class="btn-login">Login</a>
                            <a href="register.php" class="btn-register">Register</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu -->
                <button class="mobile-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>
</header>

<style>
/* Header Styles - Compact */
.main-header {
    position: fixed;
    top: 0;
    width: 100%;
    background: rgba(15, 15, 26, 0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    z-index: 1000;
}

.announcement-bar {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 8px 0;
    text-align: center;
    font-size: 14px;
    position: relative;
}

.announcement-close {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 18px;
}

.navbar {
    padding: 1rem 0;
}

.nav-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.nav-logo .logo-link {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    font-weight: bold;
}

.nav-logo i {
    color: #667eea;
}

.nav-menu {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.nav-link {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-link:hover, .nav-link.active {
    color: white;
    background: rgba(102, 126, 234, 0.1);
}

.dropdown {
    position: relative;
    cursor: pointer;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background: rgba(15, 15, 26, 0.95);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 1rem;
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-menu a {
    display: block;
    padding: 0.5rem 0;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: color 0.3s ease;
}

.dropdown-menu a:hover {
    color: white;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
}

.search-box i {
    position: absolute;
    left: 12px;
    color: rgba(255,255,255,0.5);
}

.search-box input {
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 25px;
    color: white;
    width: 250px;
    transition: all 0.3s ease;
}

.search-box input:focus {
    outline: none;
    border-color: #667eea;
    width: 300px;
}

.action-btn {
    position: relative;
    width: 44px;
    height: 44px;
    background: rgba(255,255,255,0.1);
    border: none;
    border-radius: 12px;
    color: rgba(255,255,255,0.7);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.action-btn:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-menu {
    position: relative;
}

.user-btn {
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 8px;
    transition: background 0.3s ease;
}

.user-btn:hover {
    background: rgba(255,255,255,0.1);
}

.user-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: rgba(15, 15, 26, 0.95);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 1rem;
    min-width: 150px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.user-menu:hover .user-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-dropdown a {
    display: block;
    padding: 0.5rem 0;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: color 0.3s ease;
}

.user-dropdown a:hover {
    color: white;
}

.auth-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-login, .btn-register {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-login {
    color: rgba(255,255,255,0.7);
    border: 1px solid rgba(255,255,255,0.2);
}

.btn-register {
    background: #667eea;
    color: white;
}

.btn-login:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.btn-register:hover {
    background: #5a6fd8;
    transform: translateY(-2px);
}

.mobile-toggle {
    display: none;
    flex-direction: column;
    gap: 4px;
    background: none;
    border: none;
    cursor: pointer;
}

.mobile-toggle span {
    width: 20px;
    height: 2px;
    background: white;
    transition: 0.3s;
}

/* Responsive */
@media (max-width: 768px) {
    .nav-menu, .search-box, .auth-buttons {
        display: none;
    }
    
    .mobile-toggle {
        display: flex;
    }
    
    .nav-container {
        padding: 0 1rem;
    }
}
</style>

<script>
// Simple Header Interactions
document.addEventListener('DOMContentLoaded', function() {
    // Theme Toggle
    const themeToggle = document.querySelector('.theme-toggle');
    themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('light-theme');
        const icon = themeToggle.querySelector('i');
        icon.className = document.body.classList.contains('light-theme') 
            ? 'fas fa-sun' 
            : 'fas fa-moon';
    });

    // Close Announcement
    document.querySelector('.announcement-close')?.addEventListener('click', function() {
        this.closest('.announcement-bar').style.display = 'none';
    });

    // Mobile Menu (you can expand this)
    document.querySelector('.mobile-toggle')?.addEventListener('click', function() {
        alert('Mobile menu would open here - implement as needed');
    });
});
</script>