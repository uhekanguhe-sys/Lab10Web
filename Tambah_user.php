
<?php

// 1. Memanggil class Form dan Database
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

// 2. Menyiapkan pesan
$pesan = "";

// 3. Memeriksa apakah form dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 4. Mengambil data dari form
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    // 5. Melakukan validasi
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama wajib diisi dan email harus valid.";

    } else {

        // 6. Menyimpan data ke database
        try {

            $db = new Database();

            $berhasil = $db->insertUser($nama, $email);

            if ($berhasil) {
                $pesan = "Data berhasil disimpan.";
            } else {
                $pesan = "Data gagal disimpan.";
            }

            $db->close();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $pesan = "Terjadi kesalahan saat menyimpan data. Periksa email apakah sudah digunakan.";
        }
    }
}

// 7. Membuat object Form
$form = new Form("", "Simpan Pengguna");

// 8. Menambahkan field
$form->addField("nama", "Nama Lengkap");

$form->addField("email", "Email");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna</title>

</head>

<body>

    <h2>Form Input User (OOP)</h2>

    <p>
        <?php
        echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8");
        ?>
    </p>

    <?php

    // 9. Menampilkan form
    $form->displayForm();

    ?>

</body>

</html>
