<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Sertifikat</title>
    <link rel="stylesheet" type="text/css" href="style22.css">
</head>
<body>

<?php
// Periksa apakah parameter file ada dalam URL
if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // Menghindari path traversal
    $filePath = __DIR__ . '/output/' . $file;

    // Periksa apakah file benar-benar ada
    if (file_exists($filePath)) {
        echo "<h2>Sertifikat Berhasil Dibuat</h2>";
        echo "<img src='output/" . htmlspecialchars($file) . "' style='max-width:100%; height:auto;' alt='Sertifikat'>";
        echo "<br><br><a href='output/" . htmlspecialchars($file) . "' download>🔽 Download Sertifikat</a>";
    } else {
        echo "<h2>Error: File tidak ditemukan!</h2>";
    }
} else {
    echo "<h2>Error: Tidak ada file yang ditentukan!</h2>";
}
?>
