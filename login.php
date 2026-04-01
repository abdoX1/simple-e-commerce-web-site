<?php
require 'config.php';

$redirect = $_GET['redirect'] ?? 'index.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if($email === '' || $password === ''){ $error = 'Provide email and password.'; }
    else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user['password'])){
            $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email']];
            header('Location: ' . $redirect); exit;
        } else { $error = 'Invalid credentials.'; }
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
  <h2>Login</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="redirect" value="<?php echo esc($redirect); ?>">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
  </form>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
