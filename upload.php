<?php
require 'vendor/autoload.php'; // Pastikan sudah menginstal PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\IOFactory;

// Pastikan folder output ada
$outputFolder = __DIR__ . '/output/';
if (!file_exists($outputFolder) && !mkdir($outputFolder, 0777, true)) {
    die("Error: Gagal membuat folder output!");
}

// Cek apakah file sudah diunggah
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die("Error: Gagal mengunggah file Excel.");
}

// Validasi ekstensi file Excel
$fileType = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
$allowedTypes = ['xls', 'xlsx'];
if (!in_array(strtolower($fileType), $allowedTypes)) {
    die("Error: Format file tidak didukung! Harap unggah file Excel (.xls atau .xlsx).");
}

$file = $_FILES['file']['tmp_name'];

// Cek apakah template sudah diunggah
if (!isset($_FILES['upload_template']) || $_FILES['upload_template']['error'] !== UPLOAD_ERR_OK) {
    die("Error: Gagal mengunggah file template.");
}

// Validasi ekstensi file template
$templateType = pathinfo($_FILES['upload_template']['name'], PATHINFO_EXTENSION);
if (strtolower($templateType) !== 'png') {
    die("Error: Format template tidak didukung! Harap unggah file PNG.");
}

// Simpan template ke folder output
$templatePath = $outputFolder . 'template.png';
move_uploaded_file($_FILES['upload_template']['tmp_name'], $templatePath);

// Baca file Excel
try {
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray(null, true, true, true);
} catch (Exception $e) {
    die("Error: Gagal membaca file Excel. " . $e->getMessage());
}

// Path ke font
$fontRegular = __DIR__ . '/vendor/fonts/ARIAL.TTF';
$fontBold = __DIR__ . '/vendor/fonts/ARIALBD.TTF';

// Periksa apakah file font tersedia
if (!file_exists($fontRegular) || !file_exists($fontBold)) {
    die("Error: Font tidak ditemukan.");
}

// Fungsi untuk mendapatkan posisi tengah teks
function centerText($image, $text, $font, $size, $y) {
    $imageWidth = imagesx($image);
    $box = imagettfbbox($size, 0, $font, $text);
    $textWidth = $box[2] - $box[0];
    $x = ($imageWidth - $textWidth) / 2;
    imagettftext($image, $size, 0, $x, $y, imagecolorallocate($image, 0, 0, 0), $font, $text);
}

// Loop setiap baris di file Excel (dengan asumsi baris pertama adalah header)
foreach ($data as $index => $row) {
    if ($index == 1) continue; // Lewati baris pertama (header)

    $nama = trim($row['A'] ?? '');
    $email = trim($row['B'] ?? '');
    $acara = trim($row['C'] ?? '');
    $tanggal = trim($row['D'] ?? '');
    $keterangan = trim($row['E'] ?? ''); // Ambil data keterangan
    $nama_sertifikat = trim($row['F'] ?? ''); // Ambil nama sertifikat
    $jabatan = trim($row['G'] ?? '');
    $nama_jabatan = trim($row['H'] ?? '');

    if (empty($nama) || empty($email) || empty($acara) || empty($tanggal)) {
        continue; // Lewati jika ada data yang kosong
    }

    // Buat gambar dari template sertifikat
    $image = imagecreatefrompng($templatePath);
    if (!$image) {
        die("Error: Gagal memuat template sertifikat.");
    }

    // Tambahkan teks ke sertifikat dengan posisi yang sesuai
    centerText($image, strtoupper($acara), $fontBold, 120, 500); // Nama acara
    centerText($image, " DIBERIKAN KEPADA", $fontBold, 70, 750);
    centerText($image, strtoupper($nama), $fontBold, 70, 850); // Nama peserta
    centerText($image, "E-mail: $email", $fontRegular, 25, 900);
    centerText($image, $tanggal, $fontRegular, 25, 1100); // Tanggal acara
    centerText($image, strtoupper($nama_sertifikat), $fontRegular, 60, 1300); // Nama Sertifikat
    centerText($image, strtoupper($keterangan), $fontRegular, 50, 1200); // Keterangan
    centerText($image, strtoupper($jabatan), $fontBold, 60, 2100); // Jabatan
    centerText($image, strtoupper($nama_jabatan), $fontRegular, 60, 2200); // Nama Jabatan

    // Simpan gambar sertifikat dengan nama unik
    $outputFile = $outputFolder . str_replace(' ', '_', strtolower($nama)) . "_sertifikat.png";
    imagepng($image, $outputFile);
    imagedestroy($image);
}

// Redirect to view_certificates.php after processing
header("Location: view_certificates.php");
exit();
?>