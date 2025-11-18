<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_GET['username'] ?? 'Admin');
$qs = isset($_GET['username']) ? ('?username=' . urlencode($_GET['username'])) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flight_code = trim($_POST['flight_code'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $depart_date = trim($_POST['depart_date'] ?? '');
    $depart_time = trim($_POST['depart_time'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $seats = (int)($_POST['seats'] ?? 0);

    if ($flight_code === '' || $origin === '' || $destination === '' || $depart_date === '' || $depart_time === '' || $price <= 0 || $seats <= 0) {
        $msg = 'Semua field harus diisi dengan benar';
    } else {
        $mysqli = db_connect();
        $stmt = $mysqli->prepare('INSERT INTO tickets (flight_code, origin, destination, depart_date, depart_time, price, seats) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if (!$stmt) {
            $msg = 'Gagal prepare statement: ' . $mysqli->error;
        } else {
            $stmt->bind_param('ssssdii', $flight_code, $origin, $destination, $depart_date, $depart_time, $price, $seats);
            if ($stmt->execute()) {
                $msg = 'Penerbangan berhasil ditambahkan';
            } else {
                $msg = 'Gagal menambahkan penerbangan: ' . $stmt->error;
            }
            $stmt->close();
        }
        $mysqli->close();
    }

    header('Location: index.php' . $qs . '&msg=' . urlencode($msg));
    exit;
}
$page_title = 'Tambah Penerbangan';
include __DIR__ . '/../includes/header.php';
?>

    <main class="card card--lg">
      <h1 class="title">Tambah Penerbangan Baru</h1>
      <p><a class="forgot" href="index.php<?php echo $qs; ?>">Kembali ke Dashboard</a></p>
      <?php if (isset($_GET['msg'])): ?>
        <p><?php echo htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
      <form action="add_flight.php<?php echo $qs; ?>" method="post" class="form">
        <div class="form-row">
          <div class="form-group">
            <label for="flight_code">Kode Penerbangan</label>
            <input type="text" id="flight_code" name="flight_code" placeholder="Contoh: PN001" required>
          </div>
          <div class="form-group">
            <label for="origin">Kota Keberangkatan</label>
            <input type="text" id="origin" name="origin" placeholder="Contoh: Jakarta" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="destination">Kota Tujuan</label>
            <input type="text" id="destination" name="destination" placeholder="Contoh: Surabaya" required>
          </div>
          <div class="form-group">
            <label for="depart_date">Tanggal Keberangkatan</label>
            <input type="date" id="depart_date" name="depart_date" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="depart_time">Waktu Keberangkatan</label>
            <input type="time" id="depart_time" name="depart_time" required>
          </div>
          <div class="form-group">
            <label for="price">Harga per Kursi (Rp)</label>
            <input type="number" id="price" name="price" min="1" placeholder="Contoh: 850000" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group full-width">
            <label for="seats">Jumlah Kursi</label>
            <input type="number" id="seats" name="seats" min="1" placeholder="Contoh: 100" required>
          </div>
        </div>
        <button type="submit" class="btn">Tambah Penerbangan</button>
      </form>
    </main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
