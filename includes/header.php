<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($page_title ?? 'Rezky Eticketing', ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css?v=11">
  <script>
    function playNotificationSound() {
      const audio = new Audio('../assets/sound/notif.mpeg');
      audio.volume = 0.5; // Set volume to 50%
      audio.play().catch(e => console.log('Audio play failed:', e));
    }

    // Check for success messages and play sound
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      const msg = urlParams.get('msg');
      if (msg && (
        msg.includes('Pesanan dibuat') ||
        msg.includes('Bukti bayar diunggah') ||
        msg.includes('Order disetujui') ||
        msg.includes('Order ditolak')
      )) {
        playNotificationSound();
      }
    });
  </script>
</head>
<body>
  <img class="bg" src="../assets/img/bg.jpg" alt="bg" />
  <div class="wrap">
