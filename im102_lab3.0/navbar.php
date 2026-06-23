<nav class="navbar">
    <div class="logo">Product Inventory</div>

    <div class="nav-links">
<?php
if (!function_exists('isLoggedIn')) {
    require_once 'auth.php';
}
?>
        <a href="index.php">Products</a>
        <a href="add.php">Add Product</a>
        <a href="report.php">View Reports</a>
        <?php if (isLoggedIn()): ?>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-link">Login</a>
        <?php endif; ?>
    </div>
</nav>