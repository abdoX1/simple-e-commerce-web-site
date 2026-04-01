<?php
require '../config.php';
if(empty($_SESSION['is_admin'])){ header('Location: login.php'); exit; }

$stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll();

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Products</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
  <h2>Admin - Products</h2>
  <p><a href="add_product.php" class="btn">Add Product</a> <a href="../index.php" class="btn">View Shop</a></p>
  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Price</th><th></th></tr></thead>
    <tbody>
    <?php foreach($products as $p): ?>
      <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo esc($p['name']); ?></td>
        <td>$<?php echo number_format($p['price'],2); ?></td>
        <td>
          <a href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a> |
          <a href="delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
