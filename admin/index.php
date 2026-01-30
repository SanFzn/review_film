<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>
            alert('Silahkan Login terlebih dahulu!');
            window.location.href='login.php';
            </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <title>Beranda</title>
</head>
<body>
        <div class="collapse" id="navbarToggleExternalContent"></div>
        
        <nav class="navbar navbar-dark bg-dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand" class="collapse" href="index.php">Review Film</a>
            </div>
        </nav>
</body>
</html>