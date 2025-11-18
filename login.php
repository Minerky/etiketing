<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rezky Eticketing - Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>
  <img class="bg" src="assets/img/bg.jpg" alt="Airport background"/>
  <div class="wrap">
    <main class="card">
      <div class="airplane">
        <img src="assets/img/logo.png" alt="Airplane"/>
      </div>
      <h1 class="title">Rezky Eticketing</h1>
      <form class="form" action="role_router.php" method="get">
        <input type="text" name="username" placeholder="Username" autocomplete="username" required>
        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
        <button type="submit">Login</button>
      </form>
      <a class="forgot" href="#">Forgot Password?</a>
    </main>
  </div>
</body>
</html>
