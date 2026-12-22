<?php
include "DatabaseConnection.php";
include "helpers.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
  header("Location: checkout.php");
  exit;
}

$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$note = trim($_POST['note']);
$payment = $_POST['payment'];
$items = trim($_POST['items']);
$total = $_POST['total'];

if ($name == "" || $phone == "" || $address == "" || $items == "") {
  header("Location: checkout.php");
  exit;
}

$database = new DatabaseConnection();
$connection = $database->openConnection();
$order_id = $database->saveOrder($connection, $name, $phone, $address, $note, $payment, $items, $total);

setcookie("cust_name", $name, time() + 60 * 60 * 24 * 30);
setcookie("cust_phone", $phone, time() + 60 * 60 * 24 * 30);
setcookie("cust_address", $address, time() + 60 * 60 * 24 * 30);

$_SESSION['placed_order'] = orderCode($order_id);

header("Location: checkout.php");
exit;
