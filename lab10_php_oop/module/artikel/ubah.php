<h2>Ubah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->find("artikel", $id);

if (!$artikel) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

$kategoriOpt = artikelKategoriOptions($db);
$errors = [];
$values = [
    "judul" => $artikel["judul"], "kategori_id" => $artikel["kategori_id"],
    "status" => $artikel["status"],
    "tag" => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
    "isi" => $artikel["isi"],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    if (!csrf_valid()) {
        $errors["judul"] = "Token keamanan tidak valid, muat ulang halaman.";
    } else {
        $errors = artikelValidate($_POST, $kategoriOpt, $clean);
        if (!$errors) {
            if ($db->update("artikel", $id, $clean)) {
                flash("Artikel berhasil diubah.");
                redirect($base . "/artikel/index");
            }
            $errors["judul"] = "Artikel gagal diubah.";
        }
    }
}
artikelBuildForm($kategoriOpt, $values, $errors, "Simpan Perubahan")->displayForm();
