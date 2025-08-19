<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $filename = $_FILES["file"]["name"];
    $tempname = $_FILES["file"]["tmp_name"];
    $folder = "uploads/" . $filename;

    if (!is_dir("uploads")) {
        mkdir("uploads"); // agar folder nhi hai to bna de
    }

    if (move_uploaded_file($tempname, $folder)) {
        $sql = "INSERT INTO files (filename) VALUES ('$filename')";
        if ($conn->query($sql) === TRUE) {
            echo "File uploaded successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Failed to upload file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
</head>
<body>
    <h2>Upload File</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit">Upload</button>
    </form>
    <br>
    <a href="index.php">⬅️ Back to File List</a>
</body>
</html>
