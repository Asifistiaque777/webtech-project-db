<?php

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin-login.php");
  exit;
}

include "DatabaseConnection.php";
include "helpers.php";

$database = new DatabaseConnection();
$connection = $database->openConnection();

$orders = $database->getOrders($connection, "1");
$total = $database->countOrders($connection, "1");
$pending = $database->countOrders($connection, "status = 'Pending'");
$delivered = $database->countOrders($connection, "status = 'Delivered'");
$inProgress = $total - $pending - $delivered;
?>

<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Admin Panel</title>

  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="layout">

    <aside class="sidebar">

      <h2 class="logo">Admin Panel</h2>

      <nav>

        <a href="#" id="nav-items" onclick="showPage('items'); return false;">Items</a>

        <a href="#" id="nav-orders" onclick="showPage('orders'); return false;">Orders</a>
      </nav>
    </aside>

    <div class="main">

      <header class="topbar">

        <h3 id="page-title">Items</h3>

        <div>

          <a href="index.php" style="margin-right: 1px;">View Site</a>

          <a href="admin-logout.php" class="btn btn-small">Logout</a>
                </div>
      </header>

      <main class="content" id="admin-content"></main>

      <main class="content" id="orders-content" style="display: none;">
        <h2>Orders</h2>
        <p class="subtitle">All orders placed by customers (newest first). Riders update the status.</p>

        <div class="cards">
          <div class="card"><h4>Total Orders</h4><p class="number"><?php echo $total; ?></p></div>
          <div class="card"><h4>Waiting for Rider</h4><p class="number"><?php echo $pending; ?></p></div>
          <div class="card"><h4>In Progress</h4><p class="number"><?php echo $inProgress; ?></p></div>
          <div class="card"><h4>Delivered</h4><p class="number"><?php echo $delivered; ?></p></div>
        </div>

        <div class="table-box">
          <?php if ($orders->num_rows == 0) { ?>
            <p>No orders yet.</p>
          <?php } else { ?>
            <table>
              <thead>
                <tr>
                  <th>Order</th><th>Customer</th><th>Address</th><th>Items</th><th>Total</th><th>Rider</th><th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($o = $orders->fetch_assoc()) { ?>
                  <tr>
                    <td><?php echo orderCode($o['id']); ?><br><small><?php echo $o['order_date']; ?></small></td>
                    <td><?php echo safe($o['customer_name']); ?><br><?php echo safe($o['phone']); ?></td>
                    <td>
                      <?php echo safe($o['address']); ?>
                      <?php if ($o['note'] != "") { ?>
                        <br><small>Note: <?php echo safe($o['note']); ?></small>
                      <?php } ?>
                    </td>
                    <td><?php echo nl2br(safe($o['items'])); ?></td>
                    <td>৳<?php echo $o['total']; ?><br><small><?php echo safe($o['payment']); ?></small></td>
                    <td>
                      <?php if ($o['rider_name']) { ?>
                        <b><?php echo safe($o['rider_name']); ?></b>
                      <?php } else { ?>
                        <span class="empty">Not assigned yet</span>
                      <?php } ?>
                    </td>
                    <td><span class="badge <?php echo statusClass($o['status']); ?>"><?php echo $o['status']; ?></span></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          <?php } ?>
        </div>
      </main>
    </div>

  </div>

  <script src="js/data.js"></script>

  <script src="components/items.js"></script>

  <script src="js/admin.js"></script>
</body>

</html>
