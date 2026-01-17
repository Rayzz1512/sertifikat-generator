<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['upload_template'])) {
    $target_dir = "uploads/templates/";
    $target_file = $target_dir . basename($_FILES["upload_template"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Cek apakah file adalah gambar
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["upload_template"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File bukan gambar.";
            $uploadOk = 0;
        }
    }

    // Cek apakah file sudah ada
    if (file_exists($target_file)) {
        echo "Maaf, file sudah ada.";
        $uploadOk = 0;
    }

    // Cek ukuran file
    if ($_FILES["upload_template"]["size"] > 500000) {
        echo "Maaf, file terlalu besar.";
        $uploadOk = 0;
    }

    // Hanya izinkan format file tertentu
    if ($imageFileType != "png") {
        echo "Maaf, hanya file PNG yang diizinkan.";
        $uploadOk = 0;
    }

    // Cek apakah $uploadOk di-set ke 0 oleh kesalahan
    if ($uploadOk == 0) {
        echo "Maaf, file tidak diupload.";
    } else {
        if (move_uploaded_file($_FILES["upload_template"]["tmp_name"], $target_file)) {
            // Simpan path template ke session
            if (!isset($_SESSION['uploaded_templates'])) {
                $_SESSION['uploaded_templates'] = [];
            }
            $_SESSION['uploaded_templates'][] = $target_file;
            echo "File ". htmlspecialchars(basename($_FILES["upload_template"]["name"])) . " telah diupload.";
        } else {
            echo "Maaf, terjadi kesalahan saat mengupload file.";
        }
    }
}
?>