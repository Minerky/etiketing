<?php $name = htmlspecialchars($_GET['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Rezky Eticketing</title>
  <link rel="stylesheet" href="../assets/css/style.css?v=3">
</head>
<body>
  <img class="bg" src="../assets/img/bg.jpg" alt="bg" />
  <div class="wrap">
    <main class="card card--md">
      <h1 class="title">Dashboard Admin</h1>
      <?php $qs = isset($_GET['username']) ? ('?username=' . urlencode($_GET['username'])) : ''; ?>
      <p><a class="forgot" href="orders.php<?php echo $qs; ?>">Validasi Pesanan</a></p>
      <p><a class="forgot" href="tickets.php<?php echo $qs; ?>">Lihat Tiket</a></p>
      <p><a class="forgot" href="add_flight.php<?php echo $qs; ?>">Tambah Penerbangan</a></p>
      <p><a class="forgot" href="../login.php">Kembali ke Login</a></p>
    </main>
  </div>
</body>
</html>
