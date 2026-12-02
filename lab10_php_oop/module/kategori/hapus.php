<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(405);
    echo "<h2>Permintaan tidak valid</h2>";
    return;
}
$db = new Database();
flash($db->delete("kategori", (int)($_POST["id"] ?? 0))
    ? "Kategori berhasil dihapus (artikel terkait menjadi tanpa kategori)."
    : "Kategori gagal dihapus.");
redirect($base . "/kategori/index");
