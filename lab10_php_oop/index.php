<?php
// Front controller + router (whitelist)
ob_start();               // agar redirect setelah template dimuat tetap berfungsi
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require __DIR__ . "/config.php";

$base = rtrim($config["base_url"], "/");

/* ---------- helper ---------- */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function csrf_token()
{
    if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(16)); }
    return $_SESSION["csrf"];
}
function csrf_valid()
{
    return hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "");
}
function flash($msg = null)
{
    if ($msg !== null) { $_SESSION["flash"] = $msg; return null; }
    $m = $_SESSION["flash"] ?? "";
    unset($_SESSION["flash"]);
    return $m;
}
function redirect($url)
{
    ob_end_clean();
    header("Location: " . $url);
    exit;
}

/* ---------- routing ---------- */
$path = $_SERVER["PATH_INFO"] ?? null;
if ($path === null) {   // fallback jika PATH_INFO tidak tersedia
    $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    if (strpos($uri, $base) === 0) { $uri = substr($uri, strlen($base)); }
    $path = preg_replace('#^/index\.php#', "", $uri);
}
if (trim($path, "/") === "") { $path = "/artikel/index"; }

$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>Terjadi kesalahan</h2><p>Periksa koneksi database dan konfigurasi.</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
