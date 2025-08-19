<?php
include 'db.php';

// Fetch files from DB
$sql = "SELECT * FROM files";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>File CRUD</title>
</head>
<body>
    <h2>📂 File List</h2>
    <a href="upload.php">➕ Upload New File</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>File Name</th>
            <th>Uploaded At</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['filename']."</td>
                        <td>".$row['created_at']."</td>
                        <td>
                            <a href='edit.php?id=".$row['id']."'>✏️ Edit</a> | 
                            <a href='delete.php?id=".$row['id']."'>🗑️ Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No files found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
