<?php
include 'db.php';

$id = $_GET['id'];

// File name get
$sql = "SELECT * FROM files WHERE id=$id";
$result = $conn->query($sql);
$file = $result->fetch_assoc();
$filepath = "uploads/" . $file['filename'];

// Delete from uploads folder
if (file_exists($filepath)) {
    unlink($filepath);
}

// Delete from DB
$sql = "DELETE FROM files WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
