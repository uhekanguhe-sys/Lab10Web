
<?php

// 1. Menentukan module yang akan dibuka
$module = $_GET["module"] ?? "home";

// 2. Menentukan daftar module yang diizinkan
$modules = [
    "home" => [
        "judul" => "Dashboard",
        "file" => "home.php"
    ],

    "artikel" => [
        "judul" => "Halaman Artikel",
        "file" => "artikel.php"
    ]
];

// 3. Memeriksa apakah module tersedia
if (array_key_exists($module, $modules)) {

    $judul = $modules[$module]["judul"];

    $fileModule = __DIR__ . "/module/" .
                  $modules[$module]["file"];

    $halamanTidakDitemukan = false;

} else {

    $judul = "Halaman Tidak Ditemukan";

    $halamanTidakDitemukan = true;
}

// 4. Memanggil template header
require __DIR__ . "/Template/header.php";

?>

<div class="layout">

    <?php

    // 5. Memanggil template sidebar
    require __DIR__ . "/Template/sidebar.php";

    ?>

    <main class="content">

        <?php

        // 6. Memanggil module sesuai URL
        if ($halamanTidakDitemukan) {

            http_response_code(404);

            echo "<h2>404 - Halaman Tidak Ditemukan</h2>";

            echo "<p>Module yang kamu cari tidak tersedia.</p>";

            echo '<a href="index.php?module=home">Kembali ke Dashboard</a>';

        } else {

            require $fileModule;

        }

        ?>

    </main>

</div>

<?php

// 7. Memanggil template footer
require __DIR__ . "/Template/footer.php";

?>
