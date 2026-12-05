<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

$path = $_SERVER["PATH_INFO"] ?? "/user/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "user";
$page   = $segments[1] ?? "index";

$routes = [
    "user/index"  => __DIR__ . "/module/user/index.php",
    "user/tambah" => __DIR__ . "/module/user/tambah.php",
    "user/ubah"   => __DIR__ . "/module/user/ubah.php",
    "user/hapus"  => __DIR__ . "/module/user/hapus.php",
];

$routeKey = $module . "/" . $page;

// Jalankan hapus tanpa mencetak layout HTML agar redirect header berjalan mulus
if ($routeKey === "user/hapus" && isset($routes[$routeKey])) {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>