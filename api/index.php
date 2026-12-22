<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$page = basename($path);

if ($page == "" || $page == "api") {
  $page = "index.php";
}

$file = __DIR__ . "/../" . $page;

if (!preg_match('/^[a-z-]+\.php$/', $page) || !file_exists($file)) {
  http_response_code(404);
  echo "Page not found";
  exit;
}

chdir(__DIR__ . "/..");
require $file;
