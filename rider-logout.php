<?php

session_start();
unset($_SESSION['rider_id']);
header("Location: rider-login.php");
exit;
