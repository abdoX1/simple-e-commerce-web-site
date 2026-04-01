<?php
require 'config.php';

if(!isset($_SESSION['user'])){
    header('Location: login.php?redirect=checkout.php'); exit;
}

if(empty($_SESSION['cart'])){
    echo "<p>Your cart is empty. <a href='index.php'>Shop now</a></p>"; exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if($name === '' || $address === ''){ $error = 'Please provide name and address.'; }
    else {
        $items = $_SESSION['cart'];
        $total = 0; foreach($items as $it) $total += $it['price'] * $it['qty'];

        $pdo->beginTransaction();
        try{
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_price) VALUES (?,?)');
            $stmt->execute([$_SESSION['user']['id'], $total]);
            $orderId = $pdo->lastInsertId();
            $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)');
            foreach($items as $it){
                $stmtItem->execute([$orderId, $it['id'], $it['qty'], $it['price']]);
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            $success = "Order placed. Order ID: $orderId";
        } catch(Exception $e){ $pdo->rollBack(); $error = 'Could not place order.'; }
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Checkout</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
  <h2>Checkout</h2>
  <?php if(!empty($error)): ?><p class="error"><?php echo esc($error); ?></p><?php endif; ?>
  <?php if(!empty($success)): ?><p class="success"><?php echo esc($success); ?></p><?php endif; ?>
  <?php if(empty($success)): ?>
  <form method="post">
    <label>Your name <input type="text" name="name" required></label>
    <label>Address <textarea name="address" required></textarea></label>
    <button class="btn" type="submit">Place Order</button>
  </form>
  <?php endif; ?>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
