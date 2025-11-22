<?php
// --- koneksi ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "userdatatest";
$con  = mysqli_connect($host,$user,$pass,$db);
if (!$con) { die("MySQL error: ".mysqli_connect_error()); }

// --- ambil input ---
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// --- query rentan ---
$sql = "SELECT * FROM users WHERE name='$username' AND password='$password'";
$result = mysqli_query($con, $sql);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "Welcome " .$username;
} else {
    echo "Login failed";
}
mysqli_close($con);
?>