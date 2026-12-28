<?php
include "DatabaseConnection.php";
session_start();

if (!isset($_SESSION['rider_id'])) {
  header("Location: rider-login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] != "POST") {
  header("Location: rider.php");
  exit;
}

$rider_id = $_SESSION['rider_id'];
$order_id = $_POST['order_id'];
$action = $_POST['action'];

$database = new DatabaseConnection();
$connection = $database->openConnection();

if ($action == "accept") {
  $changed = $database->acceptOrder($connection, $order_id, $rider_id);

  if ($changed == 1) {
    header("Location: rider.php?page=mine");
  } else {
    $_SESSION['message'] = "Sorry, this order is already taken by another rider.";
    header("Location: rider.php?page=new");
  }
  exit;
}

if ($action == "pickup") {
  $database->changeStatus($connection, $order_id, $rider_id, "Accepted", "Picked Up");
}

if ($action == "deliver") {
  $database->changeStatus($connection, $order_id, $rider_id, "Picked Up", "Delivered");
}

header("Location: rider.php?page=mine");
exit;
