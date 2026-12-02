<?php
// Latihan 3 - uji koneksi + CRUD dasar class Database
require_once __DIR__ . '/class/Database.php';
$e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); };

echo "<h3>Uji Class Database</h3>";
try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $ok = $db->insertUser("Percobaan O'Brien", "uji" . time() . "@example.com");
    echo "Insert user (nama berisi tanda kutip): " . ($ok ? "berhasil" : "gagal") . "<br>";

    echo "<h4>Daftar user</h4><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>#" . (int)$u["id"] . " - " . $e($u["nama"]) . " (" . $e($u["email"]) . ")</li>";
    }
    echo "</ul>";
} catch (Throwable $ex) {
    echo $e($ex->getMessage());
}
