<?php
// Include database connection
include "db.php";

// Check if ID is set
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM enquiry WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to dashboard
        header("Location: Admin.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request";
}
?>