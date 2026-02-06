<?php
include "koneksi.php";

$judul = $_POST['judul'];
$genre = $_POST['id_genre'];
$durasi = $_POST['durasi'];
$tahun_rilis = $_POST['tahun_rilis'];
$sutradara = $_POST['sutradara'];
$deskripsi = $_POST['deskripsi'];

// Data file upload
$poster = $_FILES['poster']['name'];
$tmp = $_FILES['poster']['tmp_name'];
$ukuran = $_FILES['poster']['size'];
$tipe = strtolower(pathinfo($poster, PATHINFO_EXTENSION));

// Validasi apakah file diupload
if ($poster == "" || $tmp == "") {
    echo "<script>
            alert('Silakan pilih file poster!');
            window.location.href='film.php';
          </script>";
}

// Validasi tipe file
if (!in_array($tipe, ['jpg', 'jpeg', 'png'])) {
    echo "<script>
            alert('Hanya File JPG, JPEG, dan PNG yang diperbolehkan!');
            window.location.href='film.php';
            </script>";
}

// Validasi ukuran file (maks 2mb)
if ($ukuran > 2000000) {
    echo "<script>
            alert('Ukuran File terlalu besar! Maksimal 2MB.');
            window.location.href='film.php';
            </script>";
}

// Buat nama file unik
$nama_file = time() . '_' . $poster;
$tujuan = "img/" . $nama_file;

// Upload file ke folder img
if (move_uploaded_file($tmp, $tujuan)) {
    // Simpan ke DATABASE
    $query = "INSERT INTO film (judul, id_genre, durasi, tahun_rilis, sutradara, deskripsi, poster)
              VALUES ( '$judul', '$id_genre', '$durasi', '$tahun_rilis', '$sutradara', '$deskripsi', '$nama_file')";

    if(mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data Berhasil ditambahkan!');
            window.location.href='film.php';
            </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan data ke database! Error: " . mysqli_error($conn) . "');
            window.location.href='film.php';
            </script>";
    }
} else {
    echo "<script>
            alert('Upload Gambar gagal!');
            window.location.href='film.php';
            </script>";
}
?>