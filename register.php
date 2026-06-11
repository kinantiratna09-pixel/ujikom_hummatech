<?php
session_start();

$message = "";
$registerSuccess = isset($_GET['registered']) && $_GET['registered'] === '1';
$nextPage = $_GET['next'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['regUsername'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($nama === '' || $email === '' || $username === '' || $password === '') {
        $message = "Semua field wajib diisi.";
    } else {
        $_SESSION['registered_user'] = [
            'nama' => $nama,
            'email' => $email,
            'username' => $username,
            'password' => $password,
        ];

        $next = '';
        if ($nextPage === 'booking') {
            $next = '&next=booking';
        }

        header('Location: login.php?registered=1' . $next);
        exit;
    }
}

$page = 'register';
include 'partials/header.php';
?>

<section class="booking-header text-center">
    <div class="container">
        <h1 class="booking-title">Register User</h1>
        <p class="booking-subtitle">Daftar terlebih dahulu untuk bisa melakukan booking meja.</p>
    </div>
</section>

<section class="booking-section">
    <div class="container">

        <div class="booking-box">

            <?php if ($message): ?>
            <div class="alert alert-danger">
                <?= $message; ?>
            </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label-custom">Nama</label>
                    <input type="text" name="nama" class="form-control input-custom" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Email</label>
                    <input type="email" name="email" class="form-control input-custom" placeholder="Masukkan email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Username</label>
                    <input type="text" name="regUsername" class="form-control input-custom" placeholder="Masukkan username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" class="form-control input-custom" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-rgister">
                    Register
                </button>

                <div class="login-note">
                        <p class="text-center">Sudah punya akun? <a href="login.php?next=login">Masuk disini</a></p>
                    </div>


            </form>
        </div>

    </div>
</section>

<?php include 'partials/footer.php'; ?>
