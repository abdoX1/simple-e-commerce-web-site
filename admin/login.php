<?php
require '../config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $pass = $_POST['password'] ?? '';
    if($pass === ADMIN_PASS){
        $_SESSION['is_admin'] = true;
        header('Location: index.php'); exit;
    } else { $error = 'Wrong password'; }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
  <h2>Admin Login</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <form method="post">
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
  </form>
</main>
</body>
</html>
