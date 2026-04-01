<?php
require 'config.php';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Update quantities
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['update'])){
        foreach($_POST['qty'] as $pid => $q){
            $pid = (int)$pid; $q = max(0,(int)$q);
            if($q <= 0) unset($_SESSION['cart'][$pid]);
            else $_SESSION['cart'][$pid]['qty'] = $q;
        }
    }
    if(isset($_POST['remove'])){
        $rid = (int)$_POST['remove_id'];
        unset($_SESSION['cart'][$rid]);
    }
    header('Location: cart.php'); exit;
}

$items = $_SESSION['cart'];
$total = 0;
foreach($items as $it) $total += $it['price'] * $it['qty'];

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cart</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
  <h2>Your Cart</h2>
  <?php if(empty($items)): ?>
    <p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
  <?php else: ?>
    <form method="post">
    <table class="cart-table">
      <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?php echo esc($it['name']); ?></td>
          <td>$<?php echo number_format($it['price'],2); ?></td>
          <td>
            <div class="qty-wrap">
              <button type="button" class="qty-btn" data-id="<?php echo $it['id']; ?>" data-action="decrease">-</button>
              <input class="qty-input" type="number" name="qty[<?php echo $it['id']; ?>]" value="<?php echo $it['qty']; ?>" min="0" data-id="<?php echo $it['id']; ?>">
              <button type="button" class="qty-btn" data-id="<?php echo $it['id']; ?>" data-action="increase">+</button>
            </div>
          </td>
          <td class="item-subtotal" data-id="<?php echo $it['id']; ?>">$<?php echo number_format($it['price'] * $it['qty'],2); ?></td>
          <td><button type="submit" name="remove" formaction="cart.php" onclick="document.getElementById('remove_id').value=<?php echo $it['id']; ?>" class="btn secondary">Remove</button></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <input type="hidden" id="remove_id" name="remove_id" value="">
    <p class="total">Total: $<?php echo number_format($total,2); ?></p>
    <p>
      <button type="submit" name="update" class="btn">Update Cart</button>
      <a class="btn" href="checkout.php">Proceed to Checkout</a>
    </p>
    </form>
  <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

<script src="assets/script.js"></script>
</body>
</html>
