<h2>Tambah Kategori</h2>
<?php
require_once __DIR__ . "/_form.php";
$db = new Database();
$errors = [];
$values = ["nama" => ""];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    if (!csrf_valid()) {
        $errors["nama"] = "Token keamanan tidak valid, muat ulang halaman.";
    } else {
        $errors = kategoriValidate($_POST, $nama);
        if (!$errors) {
            if ($db->insert("kategori", ["nama" => $nama])) {
                flash("Kategori berhasil ditambahkan.");
                redirect($base . "/kategori/index");
            }
            $errors["nama"] = "Gagal menyimpan (nama mungkin sudah ada).";
        }
    }
}
kategoriBuildForm($values, $errors, "Simpan")->displayForm();
