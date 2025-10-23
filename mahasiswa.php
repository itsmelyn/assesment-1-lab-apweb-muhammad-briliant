<?php

// ==========================================================
// 1. DEFINISI CLASS INDUK (ENTITY)
// ==========================================================

class Mahasiswa {
    // Properti: Minimal 2 (nim, nama). Menggunakan protected/private untuk ENCAPSULATION.
    // protected agar properti ini dapat diwarisi dan diakses oleh class turunan.
    protected string $nim;
    protected string $nama;
    private string $jenis_kelamin;

    // CONSTRUCTOR: Menggunakan __construct() untuk inisialisasi objek.
    public function __construct(string $nim, string $nama, string $jenis_kelamin) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->jenis_kelamin = $jenis_kelamin;
    }

    // GETTER & SETTER (untuk mengakses/mengubah properti private/protected)
    public function getNim(): string {
        return $this->nim;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setJenisKelamin(string $jenis_kelamin): void {
        $this->jenis_kelamin = $jenis_kelamin;
    }

    public function getJenisKelamin(): string {
        return $this->jenis_kelamin;
    }

    // Method Induk: Minimal 1 method.
    public function displayInfo(): string {
        return "NIM: " . $this->getNim() . 
               ", Nama: " . $this->getNama() . 
               ", Jenis Kelamin: " . $this->getJenisKelamin();
    }
}

// ==========================================================
// 2. DEFINISI CLASS TURUNAN (INHERITANCE & POLYMORPHISM)
// ==========================================================

// Class Turunan (INHERITANCE: Mahasiswa -> Reguler)
class Reguler extends Mahasiswa {
    private string $kelas;

    // CONSTRUCTOR turunan
    public function __construct(string $nim, string $nama, string $jenis_kelamin, string $kelas) {
        // Memanggil constructor class induk
        parent::__construct($nim, $nama, $jenis_kelamin);
        $this->kelas = $kelas;
    }
    
    // POLYMORPHISM: Override minimal satu method dari class induk.
    public function displayInfo(): string {
        // Menggunakan parent::displayInfo() untuk mengambil informasi dari induk.
        $info_induk = parent::displayInfo();
        return $info_induk . ", Tipe: Reguler" . 
               ", Kelas: " . $this->kelas; // Kelas properti hanya ada di class ini
    }
    
    // Method tambahan spesifik Reguler
    public function displayStatus(): string {
        return "Mahasiswa Reguler aktif di kelas " . $this->kelas . ".";
    }
}

// Class Turunan (INHERITANCE: Mahasiswa -> Karyawan)
class Karyawan extends Mahasiswa {
    private string $tempat_kerja;

    // CONSTRUCTOR turunan
    public function __construct(string $nim, string $nama, string $jenis_kelamin, string $tempat_kerja) {
        parent::__construct($nim, $nama, $jenis_kelamin);
        $this->tempat_kerja = $tempat_kerja;
    }

    // POLYMORPHISM: Override method displayInfo() dari class induk.
    public function displayInfo(): string {
        $info_induk = parent::displayInfo();
        return $info_induk . ", Tipe: Karyawan" . 
               ", Tempat Kerja: " . $this->tempat_kerja;
    }
}

// ==========================================================
// 3. TAMPILKAN HASIL PROGRAM DI HALAMAN index.php
// ==========================================================

echo "<h1>Implementasi OOP PHP - Sistem Pengelolaan Mahasiswa</h1>";
echo "<hr>";

// 1. Membuat objek dari class Mahasiswa Reguler
$mhs_reguler = new Reguler("2024001", "Budi Santoso", "Laki-laki", "A");
echo "<h2>1. Objek Mahasiswa Reguler (Demonstrasi Constructor & Inheritance)</h2>";
echo "<strong>Panggil displayInfo() (Polymorphism):</strong><br>";
echo $mhs_reguler->displayInfo() . "<br><br>";

// Demonstrasi ENCAPSULATION (Menggunakan Setter untuk mengubah properti private)
$mhs_reguler->setJenisKelamin("Pria");
echo "<strong>Aksi Setter:</strong> Mengubah Jenis Kelamin menjadi 'Pria'.<br>";
echo "<strong>Panggil displayInfo() setelah Setter:</strong><br>";
echo $mhs_reguler->displayInfo() . "<br>";

echo "<hr>";

// 2. Membuat objek dari class Mahasiswa Karyawan
$mhs_karyawan = new Karyawan("2024002", "Siti Aisyah", "Perempuan", "PT. Maju Bersama");
echo "<h2>2. Objek Mahasiswa Karyawan (Demonstrasi Constructor & Inheritance)</h2>";
echo "<strong>Panggil displayInfo() (Polymorphism):</strong><br>";
echo $mhs_karyawan->displayInfo() . "<br><br>";

// Demonstrasi ENCAPSULATION (Menggunakan Getter untuk mengakses properti protected/private)
echo "<strong>Aksi Getter:</strong> Mengambil NIM Mahasiswa:<br>";
echo "NIM: " . $mhs_karyawan->getNim() . "<br>";

echo "<hr>";

// 3. Demonstrasi Array Objek (Fokus pada POLYMORPHISM)
$daftar_mahasiswa = [
    $mhs_reguler,
    $mhs_karyawan,
    new Reguler("2024003", "Joko Susilo", "Laki-laki", "B"),
    new Karyawan("2024004", "Rina Dewi", "Perempuan", "Kantor Walikota")
];

echo "<h2>3. Daftar Semua Mahasiswa (Demonstrasi Polymorphism)</h2>";
echo "Setiap objek merespon metode yang sama (displayInfo()) secara berbeda sesuai class-nya:<br><br>";

foreach ($daftar_mahasiswa as $mhs) {
    echo "<li>" . $mhs->displayInfo() . "</li>";
}

?>