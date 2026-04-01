<?php if(!defined('HEADER_INCLUDED')) { define('HEADER_INCLUDED', true); }
?>
<header class="site-header">
  <div class="container">
    <div class="nav-inner">
      <div class="brand">
        <span class="logo" aria-hidden="true"></span>
        <a href="index.php">Simple Shop</a>
      </div>

      <nav>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">☰</button>
        <div class="nav-links" id="navLinks">
          <a href="index.php">Home</a>
          <a href="admin/index.php">Admin</a>
        </div>
      </nav>

      <div class="nav-actions">
        <a class="icon-btn" href="cart.php" aria-label="Cart">
          Cart <span id="cart-count" class="cart-bubble"><?php echo isset($_SESSION['cart'])?array_sum(array_column($_SESSION['cart'],'qty')):0; ?></span>
        </a>
        <?php if(isset($_SESSION['user'])): ?>
          <span class="nav-user">Hi, <?php echo esc($_SESSION['user']['name']); ?></span>
          <a class="nav-link" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="nav-link" href="login.php">Login</a>
          <a class="nav-link" href="register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="mobile-menu" id="mobileMenu" style="display:none">
    <div class="container">
      <a href="index.php">Home</a>
      <a href="cart.php">Cart</a>
      <?php if(isset($_SESSION['user'])): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</header>
