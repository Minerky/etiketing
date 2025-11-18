<?php
require_once __DIR__ . '/../koneksi/db.php';
$username = trim($_GET['username'] ?? '');
if ($username === '') {
    header('Location: ../login.php');
    exit;
}

$mysqli = db_connect();
// Resolve user_id from username
$user_id = null;
if ($stmtu = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1')) {
    $stmtu->bind_param('s', $username);
    $stmtu->execute();
    $ru = $stmtu->get_result();
    if ($rowu = $ru->fetch_assoc()) { $user_id = (int)$rowu['id']; }
    $stmtu->close();
}
if ($user_id === null) {
    $mysqli->close();
    header('Location: ../login.php');
    exit;
}

$sql = 'SELECT o.id, o.ticket_id, o.passenger_name, o.qty, o.total, o.status, o.created_at,
               t.flight_code, t.origin, t.destination, t.depart_date, t.depart_time, t.price,
               tr.status AS tstatus, tr.amount, tr.payment_proof
        FROM orders o
        JOIN tickets t ON t.id = o.ticket_id
        LEFT JOIN `transactions` tr ON tr.order_id = o.id
        WHERE o.user_id = ?
        ORDER BY o.id DESC';
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    $err = $mysqli->error;
    $mysqli->close();
    http_response_code(500);
    die('SQL prepare failed (orders list): ' . $err);
}
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$orders = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$mysqli->close();

$qs = '?username=' . urlencode($username);
$page_title = 'Pesanan Saya';
include __DIR__ . '/../includes/header.php';
?>

      <main class="card card--lg">
        <h1 class="title">Pesanan Saya</h1>
        <p><a class="forgot" href="index.php<?php echo $qs; ?>">Kembali</a> • <a class="forgot" href="tickets.php<?php echo $qs; ?>">Lihat Tiket</a></p>
        <script>
          function playNotificationSound() {
            const audio = new Audio('../assets/sound/notif.mpeg');
            audio.volume = 0.5; // Set volume to 50%
            audio.play().catch(e => console.log('Audio play failed:', e));
          }

          document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const msg = urlParams.get('msg');
            if (msg && !window.location.hash.includes('#no-alert')) {
              alert(msg);
              playNotificationSound();
              // Remove msg from URL to prevent repeat on refresh
              const newUrl = window.location.pathname + window.location.search.replace(/[?&]msg=[^&]*/, '') + window.location.hash;
              window.history.replaceState({}, '', newUrl);
            }
          });
        </script>
        <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Penerbangan</th>
              <th>Rute</th>
              <th>Jadwal</th>
              <th>Penumpang</th>
              <th>Qty</th>
              <th>Total</th>
              <th>Status Order</th>
              <th>Status Transaksi</th>
              <th>Bukti Bayar</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($orders as $o): $total = isset($o['total']) ? (float)$o['total'] : ((float)($o['price'] ?? 0) * (int)$o['qty']); ?>
            <tr>
              <td><?php echo htmlspecialchars($o['flight_code'] ?? ('#'.$o['ticket_id']), ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(($o['origin'] ?? '') . ' → ' . ($o['destination'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(($o['depart_date'] ?? '') . ' ' . ($o['depart_time'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($o['passenger_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo (int)$o['qty']; ?></td>
            <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
            <td><span class="badge <?php echo ($o['status']==='confirmed'?'good':($o['status']==='cancelled'?'bad':'warn')); ?>"><?php echo htmlspecialchars($o['status'] ?? 'pending', ENT_QUOTES, 'UTF-8'); ?></span></td>
            <td><span class="badge <?php echo ($o['tstatus']==='verified'?'good':($o['tstatus']==='rejected'?'bad':'warn')); ?>"><?php echo htmlspecialchars($o['tstatus'] ?? 'waiting', ENT_QUOTES, 'UTF-8'); ?></span></td>
            <td>
              <?php if (!empty($o['payment_proof'])): ?>
                <a class="forgot" href="../<?php echo htmlspecialchars($o['payment_proof'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">Lihat</a>
              <?php else: ?>
                <a class="forgot" href="upload_proof.php<?php echo $qs . '&order_id=' . (int)$o['id']; ?>">Upload</a>
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($o['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
              <?php if ($o['status'] === 'confirmed' || $o['status'] === 'cancelled'): ?>
                <form action="delete_order.php<?php echo $qs; ?>" method="post" style="display:inline;">
                  <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
                  <input type="hidden" name="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
                  <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
