<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";  // Ganti jika menggunakan user lain
$pass = "";      // Ganti dengan password database
$dbname = "sertifikat"; // Sesuaikan dengan nama database

$conn = new mysqli($host, $user, $pass, $dbname);

// Periksa koneksi database
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari formulir dengan validasi sederhana
$nama = trim($_POST['nama']) ?: die("Nama harus diisi!");
$email = trim($_POST['email']) ?: die("Email harus diisi!");
$acara = trim($_POST['acara']) ?: die("Nama acara harus diisi!");
$tanggal = trim($_POST['tanggal']) ?: die("Tanggal harus diisi!");
$keterangan = trim($_POST['keterangan']) ?: "Peserta"; // Default
$nama_sertifikat = trim($_POST['nama_sertifikat']) ?: "Sertifikat Penghargaan"; 
$jabatan = trim($_POST['jabatan']) ?: "Peserta";
$nama_jabatan = trim($_POST['nama_jabatan']) ?: "-";

// Simpan ke database dengan prepared statement
$stmt = $conn->prepare("INSERT INTO peserta (nama, email, acara, tanggal, keterangan, nama_sertifikat, jabatan, nama_jabatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $nama, $email, $acara, $tanggal, $keterangan, $nama_sertifikat, $jabatan, $nama_jabatan);
$stmt->execute();
$stmt->close();

// Pastikan folder output ada
$outputFolder = __DIR__ . '/output/';
if (!file_exists($outputFolder) && !mkdir($outputFolder, 0777, true)) {
    die("Gagal membuat folder output!");
}

// Path ke font
$fontRegular = __DIR__ . '/vendor/fonts/ARIAL.TTF';
$fontBold = __DIR__ . '/vendor/fonts/ARIALBD.TTF';

// Periksa apakah file font tersedia
if (!file_exists($fontRegular) || !file_exists($fontBold)) {
    die("Error: Font tidak ditemukan!");
}

// Memproses file template yang diunggah
if (isset($_FILES['upload_template']) && $_FILES['upload_template']['error'] == 0) {
    $file_tmp = $_FILES['upload_template']['tmp_name'];
    $file_name = $_FILES['upload_template']['name'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

    // Validasi ekstensi file
    if (strtolower($file_ext) == 'png') {
        // Buat gambar dari template sertifikat
        $image = imagecreatefrompng($file_tmp);
        if (!$image) {
            die("Error: Gagal memuat template sertifikat.");
        }
    } else {
        die("File yang diunggah bukan format PNG.");
    }
} else {
    die("Terjadi kesalahan saat mengunggah file template.");
}

// Warna teks
$black = imagecolorallocate($image, 0, 0, 0);

// Fungsi untuk mendapatkan posisi tengah teks
function centerText($image, $text, $font, $size, $y) {
    $imageWidth = imagesx($image);
    $box = imagettfbbox($size, 0, $font, $text);
    $textWidth = $box[2] - $box[0];
    $x = ($imageWidth - $textWidth) / 2;
    imagettftext($image, $size, 0, $x, $y, imagecolorallocate($image, 0, 0, 0), $font, $text);
}

// Tambahkan teks ke sertifikat dengan posisi yang sesuai
centerText($image, strtoupper($acara), $fontBold, 120, 500); // Nama acara
centerText($image, "DIBERIKAN KEPADA", $fontBold, 70, 750);
centerText($image, strtoupper($nama), $fontBold, 70, 850); // Nama peserta
centerText($image, "E-mail: $email", $fontRegular, 25, 900);
centerText($image, $tanggal, $fontRegular, 25, 1100); // Tanggal acara
centerText($image, strtoupper($nama_sertifikat), $fontRegular, 60, 1300); // Nama Sertifikat
centerText($image, strtoupper($keterangan), $fontRegular, 50, 1200); // Keterangan
centerText($image, strtoupper($jabatan), $fontBold, 60, 2100); // Jabatan
centerText($image, strtoupper($nama_jabatan), $fontRegular, 60, 2200); // Nama Jabatan

// Path output sertifikat
$outputFile = $outputFolder . str_replace(' ', '_', strtolower($nama)) . '_sertifikat.png';

// Simpan gambar sertifikat
imagepng($image, $outputFile);
imagedestroy($image);

// Redirect ke allround.php untuk melihat sertifikat
header("Location: allround.php?file=" . urlencode(basename($outputFile)));
exit();

// Tutup koneksi database
$conn->close();
?> 