
<?php

class Mahasiswa {

    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData() {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programBaru) {
        $this->programStudi = $programBaru;
    }
}

// Membuat tiga object mahasiswa
$mhs1 = new Mahasiswa("312510248", "Heru", "Teknik Informatika");

$mhs2 = new Mahasiswa("312510249", "Andi", "Sistem Informasi");

$mhs3 = new Mahasiswa("312510250", "Budi", "Manajemen");

// Menampilkan data mahasiswa pertama
echo "<h3>Mahasiswa 1</h3>";
$mhs1->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Program Studi Diubah</h3>";
$mhs1->tampilkanData();

// Menampilkan mahasiswa kedua
echo "<h3>Mahasiswa 2</h3>";
$mhs2->tampilkanData();

// Menampilkan mahasiswa ketiga
echo "<h3>Mahasiswa 3</h3>";
$mhs3->tampilkanData();

?>
