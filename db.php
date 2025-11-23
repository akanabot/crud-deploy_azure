<?php

$host = getenv('DB_HOST');
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');
$db_name = getenv('DB_NAME');

if (!$host) {
    $host = 'localhost';
    $username = 'root'; 
    $password = '';     
    $db_name = 'kampus_db'; 
}

$conn = mysqli_init();

$conn->real_connect($host, $username, $password, $db_name, 3306);

if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
?>