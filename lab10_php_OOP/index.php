<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

// Ambil alamat dasar project secara otomatis agar tetap bekerja
// meskipun nama folder project berbeda.
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl);

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routes = [
    "barang/index" => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php",
    "latihan/mobil" => __DIR__ . "/module/latihan/mobil.php",
    "latihan/mahasiswa" => __DIR__ . "/module/latihan/mahasiswa.php",
    "latihan/form" => __DIR__ . "/module/latihan/form.php",
    "latihan/produk" => __DIR__ . "/module/latihan/produk.php"
];

$routeKey = $module . "/" . $page;
include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
    echo '<p>Route yang diminta tidak terdaftar dalam whitelist.</p>';
}
include __DIR__ . "/template/footer.php";
