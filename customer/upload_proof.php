<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_GET['username'] ?? '');
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($username === '' || $order_id <= 0) {
  header('Location: orders.php' . ($username ? ('?username=' . urlencode($username)) : ''));
  exit;
}

$mysqli = db_connect();
// Resolve user_id
$user_id = null;
if ($stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1')) {
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) { $user_id = (int)$row['id']; }
  $stmt->close();
}
if ($user_id === null) {
  $mysqli->close();
  header('Location: ../login.php');
  exit;
}

// Pastikan order milik user
if ($stmt = $mysqli->prepare('SELECT id FROM orders WHERE id = ? AND user_id = ? LIMIT 1')) {
  $stmt->bind_param('ii', $order_id, $user_id);
  $stmt->execute();
  $res = $stmt->get_result();
  $own = (bool)$res->fetch_assoc();
  $stmt->close();
  if (!$own) {
    $mysqli->close();
    header('Location: orders.php?username=' . urlencode($username) . '&msg=' . urlencode('Order tidak ditemukan'));
    exit;
  }
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
    $msg = 'Upload gagal. Coba lagi.';
  } else {
    $file = $_FILES['proof'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeExt = strtolower(preg_replace('/[^a-z0-9]+/i', '', $ext));
    $allowed = ['jpg','jpeg','png','pdf'];
    if (!in_array($safeExt, $allowed, true)) {
      $msg = 'Format tidak didukung (jpg, jpeg, png, pdf).';
    } else {
      $dir = __DIR__ . '/../assets/proofs';
      if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
      $fname = 'order_' . $order_id . '_' . time() . '.' . $safeExt;
      $dest = $dir . '/' . $fname;
      if (move_uploaded_file($file['tmp_name'], $dest)) {
        $relPath = 'assets/proofs/' . $fname;
        // Simpan ke transactions
        if ($stmt = $mysqli->prepare('UPDATE `transactions` SET payment_proof = ? WHERE order_id = ?')) {
          $stmt->bind_param('si', $relPath, $order_id);
          $stmt->execute();
          $stmt->close();
        }
        $mysqli->close();
        header('Location: orders.php?username=' . urlencode($username) . '&msg=' . urlencode('Bukti bayar diunggah'));
        exit;
      } else {
        $msg = 'Gagal menyimpan file.';
      }
    }
  }
}
$mysqli->close();
$qs = '?username=' . urlencode($username);
$page_title = 'Upload Bukti Bayar';
include __DIR__ . '/../includes/header.php';
?>

    <main class="card card--sm">
      <h1 class="title">Upload Bukti Bayar</h1>
      <p><a class="forgot" href="orders.php<?php echo $qs; ?>">Kembali ke Pesanan Saya</a></p>
      <?php if ($msg): ?><p><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
      <form action="upload_proof.php<?php echo $qs . '&order_id=' . (int)$order_id; ?>" method="post" enctype="multipart/form-data">
        <div class="row">
          <input type="file" name="proof" accept="image/*,application/pdf" required>
        </div>
        <div class="row">
          <button type="submit">Upload</button>
        </div>
      </form>
    </main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
