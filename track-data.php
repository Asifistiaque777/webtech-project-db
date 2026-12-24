<?php
include "DatabaseConnection.php";
include "helpers.php";

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] != "POST") {
  echo json_encode(array("found" => false));
  exit;
}

$orderCode = strtoupper(trim($_POST['order_id']));
$phone = trim($_POST['phone']);

if (!preg_match('/^ORD-([0-9]+)$/', $orderCode, $match)) {
  echo json_encode(array("found" => false));
  exit;
}

$order_id = intval($match[1]) - 1000;

$database = new DatabaseConnection();
$connection = $database->openConnection();
$result = $database->trackOrder($connection, $order_id, $phone);

if ($result->num_rows != 1) {
  echo json_encode(array("found" => false));
  exit;
}

$o = $result->fetch_assoc();

$order = array(
  "id" => orderCode($o['id']),
  "name" => $o['customer_name'],
  "phone" => $o['phone'],
  "date" => $o['order_date'],
  "status" => $o['status'],
  "address" => $o['address'],
  "total" => $o['total'],
  "riderName" => $o['rider_name'],
  "items" => explode("\n", trim($o['items']))
);

echo json_encode(array("found" => true, "order" => $order));
