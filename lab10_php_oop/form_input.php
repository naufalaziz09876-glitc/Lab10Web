<?php
// Latihan 2 - Pengembangan Form
require_once __DIR__ . '/class/Form.php';

$e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); };
$hasil = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = [
        "Nama"          => trim($_POST["nama"] ?? ""),
        "Email"         => trim($_POST["email"] ?? ""),
        "Tanggal Lahir" => trim($_POST["tgl_lahir"] ?? ""),
        "Jenis Kelamin" => $_POST["jenis_kelamin"] ?? "",
        "Agama"         => $_POST["agama"] ?? "",
        "Hobi"          => implode(", ", (array)($_POST["hobi"] ?? [])),
        "Alamat"        => trim($_POST["alamat"] ?? ""),
    ];
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea");

// nilai default (select + textarea) sekaligus mempertahankan input saat POST
$form->setValues($_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : [
    "agama" => "Islam", "alamat" => "Bekasi, Jawa Barat"
]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title>
<style>body{font-family:sans-serif;margin:2rem}td{padding:4px 8px;vertical-align:top}</style></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($hasil): ?>
<h3>Data yang diterima</h3>
<table border="1" cellpadding="6">
<?php foreach ($hasil as $k => $v): ?>
<tr><th align="left"><?= $e($k) ?></th><td><?= $e($v) ?></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>
