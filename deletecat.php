<?php
include 'db.php'; // database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get image name to delete file also
    $res = $conn->query("SELECT image FROM categories WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $image = $row['image'];

        if (!empty($image) && file_exists("uploads/" . $image)) {
            unlink("uploads/" . $image); // delete image file
        }
    }

    // Delete record
    $sql = "DELETE FROM categories WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href='allcat.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: allcat.php");
    exit;
}
?>
