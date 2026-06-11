<?php
session_start();

$message = "";
$registerSuccess = isset($_GET['registered']) && $_GET['registered'] === '1';
$nextPage = $_GET['next'] ?? '';
$loginSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $registeredUser = $_SESSION['registered_user'] ?? null;

        if (!$registeredUser) {
            $message = "Username atau password salah! Silakan register terlebih dahulu.";
        } elseif ($username === $registeredUser['username'] && $password === $registeredUser['password']) {
            $loginSuccess = true;
            $_SESSION['booking_allowed'] = true;
        } else {
            $message = "Username atau password salah!";
        }
    } elseif (isset($_POST['ok_continue'])) {
        $_SESSION['booking_allowed'] = true;
        $next = $_POST['next'] ?? '';
        if ($next === 'booking') {
            header('Location: booking.php');
        } else {
            header('Location: index.php');
        }
        exit;
    }
}

$page = 'login';
include 'partials/header.php';
?>

<section class="login-header">

    <div class="container text-center">

        <span class="section-badge">
            🔐 Member Login
        </span>

        <h1 class="login-title">
            Welcome Back
        </h1>

        <p class="login-subtitle">
            Masuk untuk menikmati layanan Haven Coffee House.
        </p>

    </div>

</section>

<section class="login-section">

    <div class="container">

        <div class="login-box">

            <?php if ($message): ?>
            <div class="alert alert-danger">
                <?= $message; ?>
            </div>
            <?php endif; ?>

            <?php if ($registerSuccess): ?>
            <div class="alert alert-success">
                Registrasi berhasil! Silakan login untuk melanjutkan.
            </div>
            <?php endif; ?>

            <?php if ($loginSuccess): ?>
                <div class="login-success-card text-center">
                    <h2>Anda berhasil login</h2>
                    <p>Tekan OK untuk melanjutkan ke halaman booking.</p>
                    <form method="POST">
                        <input type="hidden" name="next" value="<?= htmlspecialchars($nextPage) ?>">
                        <button type="submit" name="ok_continue" class="btn btn-login mt-3">OK</button>
                    </form>
                </div>
            <?php else: ?>
                <h2 class="login-card-title">Masuk ke akun kamu</h2>
                <p class="login-desc">Login untuk bisa booking meja. Jika belum daftar, silakan register dulu.</p>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                            name="username"
                            class="form-control"
                            placeholder="Masukkan username"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <button type="submit"
                            name="login"
                            class="btn btn-login">
                        Login
                    </button>

                    <div class="login-note">
                        <p class="text-center">Belum punya akun? <a href="register.php?next=booking">Daftar disini</a></p>
                    </div>

                </form>
            <?php endif; ?>

        </div>

    </div>

</section>

<?php include 'partials/footer.php'; ?>