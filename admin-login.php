<?php
session_start();

if (isset($_SESSION['admin_logged_in'])) {
  header("Location: admin.php");
  exit;
}

$error = "";
if (isset($_SESSION['login_error'])) {
  $error = $_SESSION['login_error'];
  unset($_SESSION['login_error']);
}

$saved_email = "";
if (isset($_COOKIE['admin_email'])) {
  $saved_email = $_COOKIE['admin_email'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">
  <div class="auth-card">
    <h1>Admin Login</h1>
    <p class="subtitle">Please login to manage the system</p>

    <form method="post" action="admin-check.php">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" placeholder="admin@gmail.com" value="<?php echo htmlspecialchars($saved_email); ?>">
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

    <p class="hint">Demo login: admin@gmail.com / admin123</p>
    <p class="hint">Are you a rider? <a href="rider-login.php">Rider Login</a></p>
    <p class="hint"><a href="index.php">← Back to Order Page</a></p>
  </div>

</body>
</html>
