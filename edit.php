<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM files WHERE id=$id";
$result = $conn->query($sql);
$file = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newname = $_POST["filename"];
    $sql = "UPDATE files SET filename='$newname' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit File</title>
</head>
<body>
    <h2>Edit File</h2>
    <form method="POST">
        <input type="text" name="filename" value="<?php echo $file['filename']; ?>" required>
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="index.php">⬅️ Back to File List</a>
</body>
</html>
