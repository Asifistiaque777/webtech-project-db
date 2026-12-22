<?php

session_start();

$name = "";
$phone = "";
$address = "";
if (isset($_COOKIE['cust_name']))    { $name = $_COOKIE['cust_name']; }
if (isset($_COOKIE['cust_phone']))   { $phone = $_COOKIE['cust_phone']; }
if (isset($_COOKIE['cust_address'])) { $address = $_COOKIE['cust_address']; }

$placed = "";
if (isset($_SESSION['placed_order'])) {
  $placed = $_SESSION['placed_order'];
  unset($_SESSION['placed_order']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="shop">

  <header class="site-header">
    <h2>🍔 FoodParcel <span>Express</span></h2>
    <nav>
      <a href="index.php">← Back to Order</a>
    </nav>
  </header>

  <div class="shop-main">

  <div class="checkout-layout" id="checkout-layout">

    <div class="box" id="form-box">
      <h3>Customer Details</h3>

      <form id="checkout-form" method="post" action="save-customer.php">

        <input type="hidden" id="items" name="items" value="">
        <input type="hidden" id="total" name="total" value="">

        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" placeholder="Your name" value="<?php echo htmlspecialchars($name); ?>">
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>">
        </div>

        <div class="form-group">
          <label for="address">Delivery Address</label>
          <textarea id="address" name="address" rows="3" placeholder="House, road, area"><?php echo htmlspecialchars($address); ?></textarea>
        </div>

        <div class="form-group">
          <label>Payment Method</label>
          <div class="radio-group">
            <label><input type="radio" name="payment" value="Cash on Delivery" checked> Cash on Delivery</label>
            <label><input type="radio" name="payment" value="bKash"> bKash</label>
          </div>
        </div>

        <div class="form-group">
          <label for="note">Note (optional)</label>
          <textarea id="note" name="note" rows="2" placeholder="For parcel: write pickup address here"></textarea>
        </div>

        <p class="error" id="error"></p>
        <button type="submit" class="btn">Place Order</button>
      </form>
    </div>

    <div class="box" id="summary-box">
      <h3>Order Summary</h3>
      <div id="summary"></div>
      <div class="totals" id="summary-totals"></div>
    </div>

  </div>

  <div class="box success-box" id="empty-box" style="display: none;">
    <h3>Your cart is empty</h3>
    <a href="index.php" class="btn">Go to Order Page</a>
  </div>

  <div class="box success-box" id="success-box" style="display: none;">
    <h2>✅ Order Placed!</h2>
    <p>Thank you! Your order ID is <b id="order-id"></b>.</p>
    <p class="subtitle">We will contact you on your phone soon.</p>
    <a href="track-order.php" class="btn">Track Your Order</a>
    <a href="index.php" class="btn btn-outline">Order Again</a>
  </div>

  </div>

  <footer class="site-footer">
    <div class="footer-content">
      <div>
        <h3>🍔 FoodParcel <span>Express</span></h3>
        <p>Fast food and parcel delivery, right to your door.</p>
      </div>
      <div class="footer-buttons">
        <a href="rider-login.php" class="btn btn-small btn-outline">Rider Login</a>
        <a href="admin-login.php" class="btn btn-small">Admin Login</a>
      </div>
    </div>
    <p class="copyright">© 2026 FoodParcel Express. All rights reserved.</p>
  </footer>

  <script>var placedOrder = "<?php echo htmlspecialchars($placed); ?>";</script>
  <script src="js/data.js"></script>
  <script src="js/checkout.js"></script>
</body>
</html>
