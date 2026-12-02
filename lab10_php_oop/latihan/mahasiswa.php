<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$m1 = new Mahasiswa("312410001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("312410002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312410003", "Citra Dewi", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Bukti object independen: hanya $m2 diubah
$m2->ubahProgramStudi("Teknik Elektro");
echo "<h3>Setelah \$m2 mengubah program studi (m1 &amp; m3 tetap)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
