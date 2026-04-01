<?php
require '../config.php';
if(empty($_SESSION['is_admin'])){ header('Location: login.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    if($name==='') $error = 'Name required.';
    else {
        $stmt = $pdo->prepare('INSERT INTO products (name,description,price,image) VALUES (?,?,?,?)');
        $stmt->execute([$name,$desc,$price,$image]);
        header('Location: index.php'); exit;
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Add Product</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
  <h2>Add Product</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <form method="post">
    <label>Name <input type="text" name="name" required></label>
    <label>Description <textarea name="description"></textarea></label>
    <label>Price <input type="number" step="0.01" name="price" required></label>
    <label>Image URL <input type="url" name="image"></label>
    <button class="btn" type="submit">Add</button>
  </form>
</main>
</body>
</html>
