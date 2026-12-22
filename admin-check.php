<?php
include "DatabaseConnection.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
  header("Location: admin-login.php");
  exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];

$database = new DatabaseConnection();
$connection = $database->openConnection();
$result = $database->adminLogin($connection, $email, $password);

if ($result->num_rows == 1) {

  $_SESSION['admin_logged_in'] = "yes";

  if (isset($_POST['remember'])) {
    setcookie("admin_email", $email, time() + 60 * 60 * 24 * 30);
  } else {
    setcookie("admin_email", "", time() - 3600);
  }

  header("Location: admin.php");
} else {
  $_SESSION['login_error'] = "Wrong email or password.";
  header("Location: admin-login.php");
}
exit;
