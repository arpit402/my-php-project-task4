<?php
$servername = "localhost";
$username = "root";   // XAMPP default username
$password = "";       // XAMPP default password (blank hota hai)
$dbname = "blog";     // apna DB naam

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
