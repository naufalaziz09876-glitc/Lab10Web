<h2>Ubah Kategori</h2>
<?php
require_once __DIR__ . "/_form.php";
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$kategori = $db->find("kategori", $id);
if (!$kategori) {
    http_response_code(404);
    echo "<p>Kategori tidak ditemukan.</p>";
    return;
}
$errors = [];
$values = ["nama" => $kategori["nama"]];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    if (!csrf_valid()) {
        $errors["nama"] = "Token keamanan tidak valid, muat ulang halaman.";
    } else {
        $errors = kategoriValidate($_POST, $nama);
        if (!$errors) {
            if ($db->update("kategori", $id, ["nama" => $nama])) {
                flash("Kategori berhasil diubah.");
                redirect($base . "/kategori/index");
            }
            $errors["nama"] = "Gagal menyimpan (nama mungkin sudah ada).";
        }
    }
}
kategoriBuildForm($values, $errors, "Simpan Perubahan")->displayForm();
