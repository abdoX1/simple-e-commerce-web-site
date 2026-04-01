<?php
require 'config.php';

$id = isset($_GET['id'])? (int)$_GET['id'] : 0;
if(!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if(!$product) { echo 'Product not found'; exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])){
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $pid = $product['id'];
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if(isset($_SESSION['cart'][$pid])){
        $_SESSION['cart'][$pid]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$pid] = [
            'id' => $pid,
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => $qty
        ];
    }
    header('Location: cart.php'); exit;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo esc($product['name']); ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
  <div class="product-detail">
    <img src="<?php echo esc($product['image']); ?>" alt="<?php echo esc($product['name']); ?>">
    <div class="info">
      <h2><?php echo esc($product['name']); ?></h2>
      <p class="price">$<?php echo number_format($product['price'],2); ?></p>
      <p><?php echo esc($product['description']); ?></p>
      <form method="post" class="product-add">
        <label>Quantity
          <div style="max-width:160px;display:flex;gap:8px;align-items:center">
            <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease">-</button>
            <input class="qty-input" type="number" name="quantity" value="1" min="1" style="width:60px;text-align:center">
            <button type="button" class="qty-btn" data-action="increase" aria-label="Increase">+</button>
          </div>
        </label>
        <button type="submit" name="add_to_cart" class="btn">Add to cart</button>
      </form>
    </div>
  </div>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
