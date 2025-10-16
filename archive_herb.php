<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Archive herb by ID (soft delete) - UPDATED QUERY
    $sql = "UPDATE herbs SET is_archived = TRUE WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error archiving record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>