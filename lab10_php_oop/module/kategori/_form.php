<?php
function kategoriBuildForm(array $values, array $errors, $submitLabel)
{
    $form = new Form("", $submitLabel);
    $form->addHidden("csrf", csrf_token());
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
function kategoriValidate(array $in, &$nama)
{
    $nama = trim($in["nama"] ?? "");
    if ($nama === "") return ["nama" => "Nama kategori wajib diisi."];
    if (mb_strlen($nama) > 80) return ["nama" => "Maksimal 80 karakter."];
    return [];
}
