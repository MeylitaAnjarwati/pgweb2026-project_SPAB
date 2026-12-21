
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "responsi";
$port = 3306;

// Membuat koneksi database
$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur karakter
mysqli_set_charset($conn, "utf8mb4");
?>
