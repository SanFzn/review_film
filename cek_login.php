<?php
session_start();
include "koneksi.php";

    $username = $_POST['username'];;
    $password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// cek user ditemukan
if ($data) {

    // jika password Tidak di-hash
    if ($password == $data['password']) {

        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        
        // Redirect berdasarkan role
        if ($data['role'] == "admin") {
        echo "<script>
                alert('Login Berhasil');
                window.location='admin/index.php'
                </script>";
    } else if ($data['role'] == "user") {
        echo "<script>
        alert('Login Berhasil');
        window.location='user/index.php'
        </script>";
        }
    } else {
        echo "<script>
        alert('Login Gagal, Username atau Password Salah'); 
        window.location='../login.php'
        </script>";
}
}
?>