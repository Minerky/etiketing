<?php
require_once __DIR__ . '/../koneksi/db.php';
$username = trim($_GET['username'] ?? 'Admin');

$mysqli = db_connect();
$sql = 'SELECT o.id, o.user_id, u.username AS username, o.ticket_id, o.passenger_name, o.qty, o.total, o.status, o.created_at,
               t.flight_code, t.origin, t.destination, t.depart_date, t.depart_time, t.price,
               tr.status AS tstatus, tr.amount, tr.payment_proof
        FROM orders o
        JOIN users u ON u.id = o.user_id
        JOIN tickets t ON t.id = o.ticket_id
        LEFT JOIN `transactions` tr ON tr.order_id = o.id
        WHERE o.status = "pending"
        ORDER BY o.id DESC';
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    $err = $mysqli->error;
    $mysqli->close();
    http_response_code(500);
    die('SQL prepare failed: ' . $err);
}
$stmt->execute();
$res = $stmt->get_result();
$orders = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$mysqli->close();

$qs = isset($_GET['username']) ? ('?username=' . urlencode($_GET['username'])) : '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Validasi Pesanan</title>
  <link rel="stylesheet" href="../assets/css/style.css?v=3">
  <script>
    function playNotificationSound() {
      const audio = new Audio('../assets/sound/notif.mpeg');
      audio.volume = 0.5; // Set volume to 50%
      audio.play().catch(e => console.log('Audio play failed:', e));
    }

    // Check for messages and show popup + play sound if applicable
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      const msg = urlParams.get('msg');
      if (msg) {
        alert(msg);
        if (msg.includes('Order disetujui') || msg.includes('Order ditolak')) {
          playNotificationSound();
        }
      }
    });
  </script>
</head>
<body>
  <img class="bg" src="../assets/img/bg.jpg" alt="bg" />
  <div class="wrap">
    <main class="card card--xl">
      <h1 class="title">Validasi Pesanan</h1>
      <p><a class="forgot" href="index.php<?php echo $qs; ?>">Kembali ke Dashboard</a></p>
      <?php if (isset($_GET['msg'])): ?>
        <p><?php echo htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
      <table>
        <thead>
          <tr>
            <th>Username</th>
            <th>Penerbangan</th>
            <th>Rute</th>
            <th>Jadwal</th>
            <th>Penumpang</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status Order</th>
            <th>Status Transaksi</th>
            <th>Bukti Bayar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): $total = isset($o['total']) ? (float)$o['total'] : ((float)($o['price'] ?? 0) * (int)$o['qty']); ?>
          <tr>
            <td><?php echo htmlspecialchars($o['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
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
                <span class="badge warn">Belum ada</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <form action="order_validate.php<?php echo $qs; ?>" method="post">
                <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
                <input type="hidden" name="action" value="approve">
                <button type="submit">Approve</button>
              </form>
              <form action="order_validate.php<?php echo $qs; ?>" method="post">
                <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
                <input type="hidden" name="action" value="reject">
                <button type="submit">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>
