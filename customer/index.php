<?php $page_title = 'Customer - Rezky Eticketing'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="card card--md">
      <h1 class="title">Beranda Customer</h1>
      <?php $qs = isset($_GET['username']) ? ('?username=' . urlencode($_GET['username'])) : ''; ?>
      <p><a class="forgot" href="tickets.php<?php echo $qs; ?>">Lihat Tiket</a></p>
      <p><a class="forgot" href="orders.php<?php echo $qs; ?>">Pesanan Saya</a></p>
      <p><a class="forgot" href="../login.php">Kembali ke Login</a></p>
    </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
