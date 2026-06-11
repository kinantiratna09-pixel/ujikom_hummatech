<?php
session_start();

if (empty($_SESSION['booking_allowed'])) {
    $_SESSION['booking_requested'] = true;
    header('Location: login.php?next=booking');
    exit;
}

$ticketData = null;
$showForm = true;
$bookingMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $telepon = htmlspecialchars(trim($_POST['telepon'] ?? ''));
    $tanggal = htmlspecialchars(trim($_POST['tanggal'] ?? ''));
    $jam = htmlspecialchars(trim($_POST['jam'] ?? ''));
    $orang = htmlspecialchars(trim($_POST['orang'] ?? ''));

    if ($nama && $telepon && $tanggal && $jam && $orang) {
        $ticketData = compact('nama', 'telepon', 'tanggal', 'jam', 'orang');
        // simpan tiket terakhir ke session agar bisa dilihat nanti
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['last_ticket'] = $ticketData;
        $_SESSION['booking_message'] = 'Booking berhasil! Simpan tiket di bawah ini dan tunjukkan saat datang ke cafe.';

        // redirect ke halaman yang menampilkan tiket terakhir untuk menghindari resubmission
        header('Location: booking.php?show=last');
        exit;
    }
}

// tampilkan tiket terakhir jika diminta melalui query param
if (isset($_GET['show']) && $_GET['show'] === 'last' && !empty($_SESSION['last_ticket'])) {
    $ticketData = $_SESSION['last_ticket'];
    $showForm = false;
    $bookingMessage = $_SESSION['booking_message'] ?? '';
    // jangan hapus session tiket di sini agar pengguna bisa mengunjungi lagi
}

$page = 'booking';
include 'partials/header.php';
?>

<section class="booking-header text-center">
    <div class="container">
        <h1 class="booking-title">Book Your Table</h1>
        <p class="booking-subtitle">
            Reservasi meja favoritmu dengan mudah.
        </p>
    </div>
</section>

<section class="booking-section">
    <div class="container">

        <div class="booking-box">

            <?php if ($bookingMessage): ?>
            <div class="alert alert-success">
                <?= $bookingMessage ?>
            </div>
            <?php endif; ?>

            <?php if ($ticketData): ?>
                <div class="ticket mt-4">
                    <div class="ticket-header">
                        <h5>🎟️ Booking Ticket</h5>
                        <span class="ticket-code">#<?= strtoupper(substr(md5($ticketData['nama'].$ticketData['tanggal'].$ticketData['jam']), 0, 8)) ?></span>
                    </div>

                    <div class="ticket-body">
                        <div class="ticket-row"><strong>Nama</strong><span><?= $ticketData['nama'] ?></span></div>
                        <div class="ticket-row"><strong>Telepon</strong><span><?= $ticketData['telepon'] ?></span></div>
                        <div class="ticket-row"><strong>Tanggal</strong><span><?= $ticketData['tanggal'] ?></span></div>
                        <div class="ticket-row"><strong>Jam</strong><span><?= $ticketData['jam'] ?></span></div>
                        <div class="ticket-row"><strong>Jumlah Orang</strong><span><?= $ticketData['orang'] ?></span></div>
                    </div>

                    <div class="ticket-footer">
                        <button type="button" class="btn btn-print-ticket">Print Ticket</button>
                        <button type="button" class="btn btn-download-ticket"
                            data-ticket='<?= htmlspecialchars(json_encode($ticketData), ENT_QUOTES, 'UTF-8') ?>'>Download Ticket</button>
                        <small class="d-block mt-2">Tunjukkan tiket ini saat kedatangan.</small>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($showForm): ?>
                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Reservasi</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Reservasi</label>
                        <input type="time" name="jam" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Orang</label>
                        <input type="number" name="orang" class="form-control" min="1" required>
                    </div>

                    <button type="submit" class="btn btn-booking">
                        Booking Sekarang
                    </button>

                </form>
            <?php endif; ?>

        </div>

    </div>
</section>

<?php include 'partials/footer.php'; ?>