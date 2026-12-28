<?php
session_start();

if (isset($_SESSION['rider_id'])) {
  header("Location: rider.php");
  exit;
}

$error = "";
if (isset($_SESSION['login_error'])) {
  $error = $_SESSION['login_error'];
  unset($_SESSION['login_error']);
}

$saved_email = "";
if (isset($_COOKIE['rider_email'])) {
  $saved_email = $_COOKIE['rider_email'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rider Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">
  <div class="auth-card">
    <h1>Rider Login</h1>
    <p class="subtitle">Login to see and deliver orders</p>

    <form method="post" action="rider-check.php">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" placeholder="rahim@rider.com" value="<?php echo htmlspecialchars($saved_email); ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password">
      </div>

      <div class="form-group">
        <label><input type="checkbox" name="remember" <?php if ($saved_email != "") { echo "checked"; } ?>> Remember my email</label>
      </div>

      <p class="error" id="error"><?php echo $error; ?></p>
      <button type="submit" name="login" class="btn">Login</button>
    </form>

    <p class="hint">Demo login: rahim@rider.com / rider123</p>
    <p class="hint">Other riders: karim@rider.com, sumon@rider.com (same password)</p>
    <p class="hint">Are you an admin? <a href="admin-login.php">Admin Login</a></p>
    <p class="hint"><a href="index.php">← Back to Order Page</a></p>
  </div>

</body>
</html>
