<?php
require '../config.php';
if(empty($_SESSION['is_admin'])){ header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if(!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if(!$product){ header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    if($name==='') $error='Name required.';
    else {
        $stmt = $pdo->prepare('UPDATE products SET name=?,description=?,price=?,image=? WHERE id=?');
        $stmt->execute([$name,$desc,$price,$image,$id]);
        header('Location: index.php'); exit;
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Product</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
  <h2>Edit Product</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <form method="post">
    <label>Name <input type="text" name="name" value="<?php echo esc($product['name']); ?>" required></label>
    <label>Description <textarea name="description"><?php echo esc($product['description']); ?></textarea></label>
    <label>Price <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required></label>
    <label>Image URL <input type="url" name="image" value="<?php echo esc($product['image']); ?>"></label>
    <button class="btn" type="submit">Save</button>
  </form>
</main>
</body>
</html>
