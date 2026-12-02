<h2>Tambah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";
$db = new Database();
$kategoriOpt = artikelKategoriOptions($db);
$errors = [];
$values = ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => [], "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    if (!csrf_valid()) {
        $errors["judul"] = "Token keamanan tidak valid, muat ulang halaman.";
    } else {
        $errors = artikelValidate($_POST, $kategoriOpt, $clean);
        if (!$errors) {
            if ($db->insert("artikel", $clean)) {
                flash("Artikel berhasil ditambahkan.");
                redirect($base . "/artikel/index");
            }
            $errors["judul"] = "Artikel gagal disimpan.";
        }
    }
}
artikelBuildForm($kategoriOpt, $values, $errors, "Simpan")->displayForm();
