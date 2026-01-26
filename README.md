# Sertifikat Generator

## Deskripsi
Sertifikat Generator adalah aplikasi berbasis web yang digunakan untuk membuat sertifikat digital secara otomatis berdasarkan data peserta. Sistem ini mendukung pembacaan data peserta dari file Excel sehingga mempermudah proses input data dalam jumlah besar. Untuk membaca dan memproses file Excel, aplikasi ini menggunakan **Composer** sebagai dependency manager dengan library pihak ketiga. Awokwowkowk

Aplikasi ini dirancang untuk membantu proses administrasi sertifikat agar lebih cepat, efisien, dan meminimalkan kesalahan input manual, khususnya pada kegiatan seperti seminar, pelatihan, dan workshop.

## Fitur Utama
- Upload data peserta melalui file Excel  
- Generate sertifikat secara otomatis  
- Manajemen template sertifikat  
- Download sertifikat satuan maupun massal  
- Manajemen data peserta  

## Teknologi yang Digunakan
- PHP  
- MySQL (XAMPP)  
- Composer  
- Library Excel Reader (PhpSpreadsheet)  
- HTML & CSS  

## Struktur Direktori
```
sertifikat-generator/
├── output/
├── template/
├── vendor/
├── allround.php
├── composer.json
├── composer.lock
├── db.php
├── delete_certificate.php
├── download_all.php
├── generate.php
├── index.html
├── result.php
├── style.css
├── style12.css
├── style22.css
├── upload.php
├── upload_template.php
└── view_certificates.php
```

## Instalasi
1. Clone atau download repository ini
2. Letakkan folder project di `htdocs`
3. Jalankan `composer install` (Jika belum tersedia coba download dan kaitkan dengan composer yang ada)
4. Import database melalui phpMyAdmin
5. Jalankan aplikasi melalui browser

## Penggunaan
1. Upload template sertifikat (A4 dalam format pixel = W : 3509 x H : 2482)
2. Upload file Excel data peserta
3. Generate sertifikat otomatis
4. Download hasil sertifikat

## Catatan
Folder `vendor` dihasilkan otomatis oleh Composer.
:)
