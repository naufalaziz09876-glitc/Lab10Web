<?php
// Dipakai bersama oleh tambah.php dan ubah.php (tidak terdaftar sebagai route)
const ARTIKEL_TAGS = ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "Web" => "Web"];
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];

function artikelKategoriOptions(Database $db)
{
    $opt = [];
    foreach ($db->getAll("kategori", "nama ASC") as $k) { $opt[$k["id"]] = $k["nama"]; }
    return $opt;
}

function artikelValidate(array $in, array $kategoriOpt, &$clean)
{
    $errors = [];
    $judul = trim($in["judul"] ?? "");
    $kat   = $in["kategori_id"] ?? "";
    $stat  = $in["status"] ?? "";
    $tags  = array_values(array_intersect((array)($in["tag"] ?? []), array_keys(ARTIKEL_TAGS)));
    $isi   = trim($in["isi"] ?? "");

    if ($judul === "") $errors["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($judul) > 150) $errors["judul"] = "Judul maksimal 150 karakter.";
    if (!isset($kategoriOpt[$kat])) $errors["kategori_id"] = "Pilih kategori yang valid.";
    if (!isset(ARTIKEL_STATUS[$stat])) $errors["status"] = "Status tidak valid.";
    if ($isi === "") $errors["isi"] = "Isi artikel wajib diisi.";

    $clean = [
        "judul" => $judul, "kategori_id" => (int)$kat, "status" => $stat,
        "tag" => implode(",", $tags), "isi" => $isi,
    ];
    return $errors;
}

function artikelBuildForm(array $kategoriOpt, array $values, array $errors, $submitLabel)
{
    $form = new Form("", $submitLabel);
    $form->addHidden("csrf", csrf_token());
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", $kategoriOpt, ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAGS);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
