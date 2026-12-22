<?php
include "DatabaseConnection.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
  header("Location: rider-login.php");
  exit;
}

$email = strtolower(trim($_POST['email']));
$password = $_POST['password'];

$database = new DatabaseConnection();
$connection = $database->openConnection();
$result = $database->riderLogin($connection, $email, $password);

if ($result->num_rows == 1) {
  $rider = $result->fetch_assoc();

  $_SESSION['rider_id'] = $rider['id'];
  $_SESSION['rider_name'] = $rider['name'];

  if (isset($_POST['remember'])) {
    setcookie("rider_email", $email, time() + 60 * 60 * 24 * 30);
  } else {
    setcookie("rider_email", "", time() - 3600);
  }

  header("Location: rider.php");
} else {
  $_SESSION['login_error'] = "Wrong email or password.";
  header("Location: rider-login.php");
}
exit;
