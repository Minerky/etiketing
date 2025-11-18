<?php
$name = isset($_GET['username']) && $_GET['username'] !== '' ? $_GET['username'] : 'Pengguna';
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Rezky Eticketing</title>
  <link rel="stylesheet" href="assets/css/style.css?v=3">
  <style>body::before{filter:blur(4px) brightness(.98)} .card{max-width:720px} .title{margin-bottom:8px}</style>
</head>
<body>
  <div class="wrap">
    <main class="card">
      <h1 class="title">Halo, <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?> 👋</h1>
      <p>Selamat datang di Rezky Eticketing.</p>
      <p><a class="forgot" href="login.php">Kembali ke Login</a></p>
    </main>
  </div>
</body>
</html>
