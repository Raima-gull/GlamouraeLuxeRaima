<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += isset($item['quantity']) ? (int)$item['quantity'] : 0;
    }
}
$currentpath = basename($_SERVER['REQUEST_URI']);
$title = "Glamourae Luxe";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="./Assets/style.css?v=<?php echo time(); ?>">
</head>
<body>

    <!-- Preloader -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>

    <!-- Navbar -->
    <nav id="shownavbar">
        <div class="upper-navbar">
            <div class="upper-left">
                <div class="menu-icon" onclick="openSidebar()"><i class="fas fa-bars"></i></div>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search..." />
                </div>
            </div>
            <div class="logo">
                <img src="./Assets/Images/gl logo-01-01.png" alt="Glamourae Luxe Logo">
            </div>
            <div class="upper-right">
                <a href="./cart.php">
                    <div class="icon position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" id="cartCount">
                            <?= $cartCount ?>
                        </span>
                    </div>
                </a>

                <a href="./Register.php">
                    <div class="icon"><i class="fas fa-user-plus"></i></div>
                </a>

                <?php if (isset($_SESSION['EmailAddress'])): ?>
                    <a href="./logout.php" title="Logout">
                        <div class="icon"><i class="fas fa-sign-out-alt text-danger"></i></div>
                    </a>
                <?php endif; ?>
            </div>
            <div class="full-search">
                <input type="text" id="fullsearchinput" placeholder="Search..." />
            </div>
        </div>

        <div class="lower-navbar">
            <ul class="nav-links">
                <li><a href="index.php" class="<?= $currentpath == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="cosmetics.php" class="<?= $currentpath == 'cosmetics.php' ? 'active' : '' ?>">Cosmetics</a></li>
                <li><a href="jewellery.php" class="<?= $currentpath == 'jewellery.php' ? 'active' : '' ?>">Jewellery</a></li>
                <li><a href="select_category.php" class="<?= $currentpath == 'select_category.php' ? 'active' : '' ?>">Compare & Choose</a></li>
                <li><a href="blog.php" class="<?= $currentpath == 'blog.php' ? 'active' : '' ?>">Blog</a></li>
                <li><a href="about.php" class="<?= $currentpath == 'about.php' ? 'active' : '' ?>">About</a></li>
                <li><a href="contact.php" class="<?= $currentpath == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="close-btn" onclick="closeSidebar()">×</div>
        <div class="sidebar-logo">
            <img src="./Assets/Images/gl logo-01-01.png" alt="Sidebar Logo">
        </div>
        <ul>
            <li><a href="index.php" class="<?= $currentpath == 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="cosmetics.php" class="<?= $currentpath == 'cosmetics.php' ? 'active' : '' ?>">Cosmetics</a></li>
            <li><a href="jewellery.php" class="<?= $currentpath == 'jewellery.php' ? 'active' : '' ?>">Jewellery</a></li>
            <li><a href="select_category.php" class="<?= $currentpath == 'select_category.php' ? 'active' : '' ?>">Compare & Choose</a></li>
            <li><a href="blog.php" class="<?= $currentpath == 'blog.php' ? 'active' : '' ?>">Blog</a></li>
            <li><a href="about.php" class="<?= $currentpath == 'about.php' ? 'active' : '' ?>">About</a></li>
            <li><a href="contact.php" class="<?= $currentpath == 'contact.php' ? 'active' : '' ?>">Contact</a></li>

            <?php if (isset($_SESSION['EmailAddress'])): ?>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt text-danger"></i>Logout</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'emptycart'): ?>
        <div id="toast-message" class="toast-error">
            🛒 Your cart is empty. Please add some products first.
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
