<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coffee Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo 'css/style.css?v=' . filemtime(__DIR__ . '/../css/style.css'); ?>">
</head>

<body>

    <!-- Navbar -->
    <?php if (!in_array($page, ['login', 'register'])): ?>
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container align-items-center">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="index.php">🌿 Haven Coffee House</a>

            <!-- Button Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'produk') ? 'active' : '' ?>" href="produk.php">Produk</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'booking') ? 'active' : '' ?>" href="booking.php">Booking</a>
                    </li>

                    <li class="nav-item d-lg-none">
                        <a class="nav-link <?= ($page == 'login') ? 'active' : '' ?>" href="login.php">Login</a>
                    </li>

                </ul>
            </div>

           <div class="nav-actions d-none d-lg-flex align-items-center">

<?php if(isset($_SESSION['booking_allowed'])): ?>

    <a href="logout.php" class="btn btn-nav-action">
        Logout
    </a>

<?php else: ?>

    <a href="login.php" class="btn btn-nav-action">
        Login
    </a>

<?php endif; ?>

</div>

        </div>
    </nav>
<?php endif; ?>