<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(405);
    echo "<h2>Permintaan tidak valid</h2>";
    return;
}
$db = new Database();
flash($db->delete("artikel", (int)($_POST["id"] ?? 0))
    ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.");
redirect($base . "/artikel/index");
