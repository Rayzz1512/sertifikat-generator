<?php
$outputFolder = __DIR__ . '/output/';
$files = array_diff(scandir($outputFolder), array('..', '.')); // Ambil semua file di folder output

// Mulai output HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Sertifikat</title>
    <link rel="stylesheet" href="style12.css"> <!-- Link ke file CSS Anda -->
    <style>
        /* Tambahkan CSS untuk tombol kembali */
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Hasil Sertifikat</h1>

    <div class="container mt-5">
        <h2>📜 Daftar Sertifikat</h2>
        <p>Silakan lihat sertifikat yang telah dihasilkan:</p>
        <ul class="list-group">
            <?php if (empty($files)): ?>
                <li class="list-group-item">Tidak ada sertifikat yang ditemukan.</li>
            <?php else: ?>
                <?php foreach ($files as $file): ?>
                    <li class="list-group-item">
                        <a href="output/<?php echo htmlspecialchars($file); ?>" download><?php echo htmlspecialchars($file); ?></a>
                        <form action="delete_certificate.php" method="post" style="display:inline;">
                            <input type="hidden" name="filename" value="<?php echo htmlspecialchars($file); ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        <form action="download_all.php" method="post">
            <button type="submit" class="btn btn-primary">Download All</button>
        </form>
        
        <!-- Tombol Kembali -->
        <a href="index.html" class="btn-back">Kembali ke Beranda</a>
    </div>
</body>
</html>