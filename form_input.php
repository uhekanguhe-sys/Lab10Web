
<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");

// Input text
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");

// Input password
$form->addField("pass", "Password", "password");

// Radio button
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);

// Select
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);

// Checkbox
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);

// Textarea
$form->addField("alamat", "Alamat Lengkap", "textarea");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
</head>
<body>

    <h2>Form Input Mahasiswa</h2>

    <?php $form->displayForm(); ?>

</body>
</html>
