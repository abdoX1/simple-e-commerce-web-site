<?php
require 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if($name===''|| $email===''|| $password===''){
        $error = 'Please fill all fields.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if($stmt->fetch()){
            $error = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $stmt->execute([$name,$email,$hash]);
            $uid = $pdo->lastInsertId();
            $_SESSION['user'] = ['id'=>$uid,'name'=>$name,'email'=>$email];
            header('Location: index.php'); exit;
        }
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
  <h2>Register</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <form method="post">
    <label>Name <input type="text" name="name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Register</button>
  </form>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
