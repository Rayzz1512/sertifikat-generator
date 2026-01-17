<?php
$outputFolder = __DIR__ . '/output/';
$zip = new ZipArchive();
$zipFileName = 'certificates.zip';

if ($zip->open($zipFileName, ZipArchive::CREATE) !== TRUE) {
    die("Error: Tidak dapat membuat file zip.");
}

$files = array_diff(scandir($outputFolder), array('..', '.'));

foreach ($files as $file) {
    $zip->addFile($outputFolder . $file, $file);
}

$zip->close();

// Mengatur header untuk mengunduh file zip
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename=' . $zipFileName);
header('Content-Length: ' . filesize($zipFileName));
readfile($zipFileName);

// Hapus file zip setelah diunduh
unlink($zipFileName);
exit();
?>