<?php
require 'config.php';

$stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Shop - Home</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="container">
  <h2>Products</h2>
  <div class="grid">
    <?php foreach($products as $p): ?>
      <div class="card">
        <div class="card-media">
          <a href="product.php?id=<?php echo $p['id']; ?>">
            <img src="<?php echo esc($p['image']); ?>" alt="<?php echo esc($p['name']); ?>">
          </a>
        </div>
        <div class="card-body">
          <h3><?php echo esc($p['name']); ?></h3>
          <p class="price">$<?php echo number_format($p['price'],2); ?></p>
          <div class="card-actions">
            <a class="btn secondary" href="product.php?id=<?php echo $p['id']; ?>">View</a>
            <form class="add-to-cart" action="product.php?id=<?php echo $p['id']; ?>" method="post">
              <input type="hidden" name="quantity" value="1">
              <button class="btn" type="submit" name="add_to_cart">Add to Cart</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php include 'footer.php'; ?>

<script src="assets/script.js"></script>
</body>
</html>
