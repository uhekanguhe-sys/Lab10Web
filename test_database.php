
<?php

require_once __DIR__ . '/class/Database.php';

try {

    // Membuat object Database
    $db = new Database();

    echo "<h2>Pengujian Database</h2>";

    echo "<p style='color:green;'>";
    echo "Koneksi database berhasil!";
    echo "</p>";

    // Mengambil data user
    $users = $db->getAllUsers();

    echo "<h3>Data Pengguna</h3>";

    if (count($users) > 0) {

        foreach ($users as $user) {

            echo "ID: " . htmlspecialchars((string)$user["id"]) . "<br>";

            echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";

            echo "Email: " . htmlspecialchars($user["email"]) . "<br><hr>";
        }

    } else {

        echo "Belum ada data pengguna.";
    }

    $db->close();

} catch (Throwable $e) {

    echo "<p style='color:red;'>";
    echo htmlspecialchars($e->getMessage());
    echo "</p>";

}

?>
