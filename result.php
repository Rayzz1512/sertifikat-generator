<?php
// Pastikan file ini dipanggil setelah generate.php atau upload.php

// Ambil parameter dari URL
$files = isset($_GET['files']) ? explode(',', $_GET['files']) : [];

if (empty($files)) {
    die("Error: Tidak ada sertifikat yang tersedia.");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Sertifikat</title>
</head>
<body>
    <h1>✅ Sertifikat Berhasil Dibuat</h1>
    <p>Silakan unduh atau lihat sertifikat Anda di bawah ini.</p>

    <?php if (count($files) == 1): ?>
        <h2>Sertifikat Anda</h2>
        <img src="output/<?= htmlspecialchars($files[0]) ?>" alt="Sertifikat" width="600"><br>
        <a href="output/<?= htmlspecialchars($files[0]) ?>" download>⬇ Unduh Sertifikat</a>
    <?php else: ?>
        <h2>Daftar Sertifikat</h2>
        <ul>
            <?php foreach ($files as $file): ?>
                <li>
                    <img src="output/<?= htmlspecialchars($file) ?>" alt="Sertifikat" width="300"><br>
                    <a href="output/<?= htmlspecialchars($file) ?>" download>⬇ Unduh <?= htmlspecialchars($file) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
