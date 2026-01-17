<?php
$outputFolder = __DIR__ . '/output/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filename'])) {
    $filename = basename($_POST['filename']); // Menghindari path traversal
    $filePath = $outputFolder . $filename;

    if (file_exists($filePath)) {
        unlink($filePath); // Hapus file
        header("Location: view_certificates.php"); // Kembali ke halaman sertifikat
        exit();
    } else {
        die("Error: File tidak ditemukan.");
    }
} else {
    die("Error: Permintaan tidak valid.");
}
?>