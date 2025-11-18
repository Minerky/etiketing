<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_GET['username'] ?? 'Admin');

$mysqli = db_connect();
$stmt = $mysqli->prepare('SELECT id, flight_code, origin, destination, depart_date, depart_time, price, seats FROM tickets ORDER BY depart_date ASC, depart_time ASC');
$stmt->execute();
$result = $stmt->get_result();
$tickets = $result->fetch_all(MYSQLI_ASSOC);

$page_title = 'Daftar Tiket - Admin Rezky Etiketing';
include __DIR__ . '/../includes/header.php';

// Pesan notifikasi
if (isset($_GET['msg'])) {
    $msg_type = $_GET['msg_type'] ?? 'info';
    echo '<div class="alert alert-' . htmlspecialchars($msg_type) . ' mb-4">' . 
         htmlspecialchars(urldecode($_GET['msg']), ENT_QUOTES, 'UTF-8') . 
         '</div>';
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="card-title mb-0"><i class="fas fa-plane-departure me-2"></i>Daftar Tiket Tersedia</h2>
        <div>
            </a>
            <a href="index.php?username=<?= urlencode($username) ?>" class="btn btn-outline-secondary">
                <i class="fas fa-home me-1"></i> Dashboard
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <?php if (count($tickets) > 0): ?>
            <div class="ticket-grid">
                <?php foreach ($tickets as $ticket):
                    $departure = new DateTime($ticket['depart_date'] . ' ' . $ticket['depart_time']);
                    $now = new DateTime();
                    $interval = $now->diff($departure);
                    $days_remaining = $interval->format('%a');
                    $is_soon = $days_remaining <= 3;
                ?>
                    <div class="ticket-card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary"><?= htmlspecialchars($ticket['flight_code']) ?></span>
                                <span class="text-muted small">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?= $departure->format('d M Y') ?>
                                </span>
                            </div>
                            <?php if ($is_soon): ?>
                                <div class="mt-2">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>
                                        Berangkat <?= $days_remaining == 0 ? 'hari ini' : "dalam $days_remaining hari" ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="text-center">
                                    <div class="h5 mb-0 fw-bold"><?= htmlspecialchars($ticket['origin']) ?></div>
                                    <small class="text-muted">Keberangkatan</small>
                                </div>
                                <div class="px-3">
                                    <i class="fas fa-plane text-primary"></i>
                                </div>
                                <div class="text-center">
                                    <div class="h5 mb-0 fw-bold"><?= htmlspecialchars($ticket['destination']) ?></div>
                                    <small class="text-muted">Tujuan</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between text-center mb-3">
                                <div>
                                    <div class="h6 mb-0"><?= $departure->format('H:i') ?> WIB</div>
                                    <small class="text-muted">Waktu</small>
                                </div>
                                <div>
                                    <div class="h6 mb-0"><?= (int)($ticket['price'] / 1000) ?>K</div>
                                    <small class="text-muted">Per Kursi</small>
                                </div>
                                <div>
                                    <div class="h6 mb-0"><?= $ticket['seats'] ?></div>
                                    <small class="text-muted">Kursi Tersedia</small>
                                </div>
                            </div>

                            <div class="text-center">
                                <div class="h5 mb-0 text-primary fw-bold">
                                    Rp <?= number_format($ticket['price'], 0, ',', '.') ?>
                                </div>
                                <small class="text-muted">Harga per Kursi</small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-plane-slash fa-4x text-muted mb-3"></i>
                    <h4>Tiket Tidak Tersedia</h4>
                    <p class="text-muted">Belum ada tiket yang ditambahkan.</p>
                </div>
                <a href="add_flight.php?username=<?= urlencode($username) ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Penerbangan
                </a>
            </div>
        <?php endif; ?>
    </div>

<?php
$stmt->close();
$mysqli->close();
include __DIR__ . '/../includes/footer.php';
?>
