<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_GET['username'] ?? '');
if ($username === '') {
    header('Location: ../login.php');
    exit;
}

$mysqli = db_connect();
$stmt = $mysqli->prepare('SELECT id, flight_code, origin, destination, depart_date, depart_time, price, seats FROM tickets WHERE seats > 0 ORDER BY depart_date ASC, depart_time ASC');
$stmt->execute();
$result = $stmt->get_result();
$tickets = $result->fetch_all(MYSQLI_ASSOC);

$page_title = 'Daftar Tiket - Rezky Etiketing';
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
            <a href="orders.php?username=<?= urlencode($username) ?>" class="btn btn-outline-primary me-2">
                <i class="fas fa-ticket-alt me-1"></i> Pesanan Saya
            </a>
            <a href="index.php?username=<?= urlencode($username) ?>" class="btn btn-outline-secondary">
                <i class="fas fa-home me-1"></i> Beranda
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

                            <form class="order-form" action="order_create.php" method="post">
                                <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">
                                <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">

                                <div class="mb-3">
                                    <label for="passenger_name_<?= $ticket['id'] ?>" class="form-label small text-muted mb-1">Nama Penumpang</label>
                                    <input type="text" class="form-control form-control-sm" id="passenger_name_<?= $ticket['id'] ?>"
                                           name="passenger_name" placeholder="Masukkan nama penumpang" required>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 100px;">
                                        <label for="qty_<?= $ticket['id'] ?>" class="form-label small text-muted mb-1">Jumlah</label>
                                        <input type="number" class="form-control form-control-sm" id="qty_<?= $ticket['id'] ?>"
                                               name="qty" value="1" min="1" max="<?= $ticket['seats'] ?>" required>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="h5 mb-0 text-primary fw-bold" id="total-price-<?= $ticket['id'] ?>">
                                            Rp <?= number_format($ticket['price'], 0, ',', '.') ?>
                                        </div>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3">
                                    <i class="fas fa-shopping-cart me-1"></i> Pesan Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-plane-slash fa-4x text-muted mb-3"></i>
                    <h4>Tiket Tidak Tersedia</h4>
                    <p class="text-muted">Maaf, saat ini tidak ada tiket yang tersedia.</p>
                </div>
                <a href="index.php?username=<?= urlencode($username) ?>" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        <?php endif; ?>
    </div>

<script>
// Update total price when quantity changes
document.addEventListener('DOMContentLoaded', function() {
    const qtyInputs = document.querySelectorAll('input[name="qty"]');
    qtyInputs.forEach(input => {
        input.addEventListener('input', function() {
            const ticketId = this.closest('form').querySelector('input[name="ticket_id"]').value;
            const price = parseFloat(this.closest('.ticket-card').querySelector('.h6.mb-0').textContent.replace('K', '000').replace(/[^\d]/g, ''));
            const qty = parseInt(this.value) || 1;
            const total = price * qty;
            const totalElement = document.getElementById(`total-price-${ticketId}`);
            totalElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    });

    // Konfirmasi sebelum submit pesanan
    const forms = document.querySelectorAll('form.order-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const passengerName = form.querySelector('input[name="passenger_name"]').value.trim();
            const qty = form.querySelector('input[name="qty"]').value;
            const totalText = form.querySelector('.h5.mb-0.text-primary.fw-bold').textContent;
            const total = totalText.replace('Rp ', '').replace(/\./g, '');

            if (confirm(`Konfirmasi pemesanan:\n\n` +
                        `Nama: ${passengerName}\n` +

<?php
$stmt->close();
$mysqli->close();
include __DIR__ . '/../includes/footer.php';
?>