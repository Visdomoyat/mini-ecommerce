<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'mini_ecommerce';

$conn = mysqli_connect($host, $user,$pass,$dbname);
if (!$conn) {
    die('connection failed: ' . mysqli_connect_error());
}
echo "connected successfully!";
?>