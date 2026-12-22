<?php
mysqli_report(MYSQLI_REPORT_OFF);

class DatabaseConnection
{
    function openConnection()
    {
        $connection = @new mysqli("localhost", "root", "", "foodparcel");

        if ($connection->connect_error) {
            die("ডাটাবেজ কানেক্ট হয়নি। XAMPP তে MySQL Start আছে কি না এবং database.sql import করা হয়েছে কি না দেখুন।");
        }

        $connection->set_charset("utf8mb4");
        return $connection;
    }

    function adminLogin($connection, $email, $password)
    {
        $email = $connection->real_escape_string($email);
        $password = $connection->real_escape_string($password);

        $sql = "SELECT * FROM admins WHERE email='" . $email . "' AND password='" . $password . "'";
        return $connection->query($sql);
    }

    function riderLogin($connection, $email, $password)
    {
        $email = $connection->real_escape_string($email);
        $password = $connection->real_escape_string($password);

        $sql = "SELECT * FROM riders WHERE email='" . $email . "' AND password='" . $password . "'";
        return $connection->query($sql);
    }

    function saveOrder($connection, $name, $phone, $address, $note, $payment, $items, $total)
    {
        $name = $connection->real_escape_string($name);
        $phone = $connection->real_escape_string($phone);
        $address = $connection->real_escape_string($address);
        $note = $connection->real_escape_string($note);
        $payment = $connection->real_escape_string($payment);
        $items = $connection->real_escape_string($items);
        $total = intval($total);

        $sql = "INSERT INTO orders (customer_name, phone, address, note, payment, items, total) VALUES ('" . $name . "', '" . $phone . "', '" . $address . "', '" . $note . "', '" . $payment . "', '" . $items . "', " . $total . ")";
        $connection->query($sql);

        return $connection->insert_id;
    }

    function getOrders($connection, $where)
    {
        $sql = "SELECT orders.*, riders.name AS rider_name FROM orders LEFT JOIN riders ON orders.rider_id = riders.id WHERE " . $where . " ORDER BY orders.id DESC";
        return $connection->query($sql);
    }

    function countOrders($connection, $where)
    {
        $result = $connection->query("SELECT COUNT(*) AS total FROM orders WHERE " . $where);
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    function acceptOrder($connection, $order_id, $rider_id)
    {
        $sql = "UPDATE orders SET status='Accepted', rider_id=" . intval($rider_id) . " WHERE id=" . intval($order_id) . " AND status='Pending'";
        $connection->query($sql);
        return $connection->affected_rows;
    }

    function changeStatus($connection, $order_id, $rider_id, $oldStatus, $newStatus)
    {
        $sql = "UPDATE orders SET status='" . $newStatus . "' WHERE id=" . intval($order_id) . " AND rider_id=" . intval($rider_id) . " AND status='" . $oldStatus . "'";
        $connection->query($sql);
        return $connection->affected_rows;
    }

    function trackOrder($connection, $order_id, $phone)
    {
        $phone = $connection->real_escape_string($phone);

        $sql = "SELECT orders.*, riders.name AS rider_name FROM orders LEFT JOIN riders ON orders.rider_id = riders.id WHERE orders.id=" . intval($order_id) . " AND orders.phone='" . $phone . "'";
        return $connection->query($sql);
    }
}
