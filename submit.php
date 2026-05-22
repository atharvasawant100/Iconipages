<?php
// Include database connection
include "db.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = $_POST['Name'];
    $email = $_POST['Email'];
    $message = $_POST['Message'];

    // Insert query
    $sql = "INSERT INTO enquiry (Name, Email, Message) 
            VALUES ('$name', '$email', '$message')";

    // Execute query
    if (mysqli_query($conn, $sql)) {
        // Redirect after success
        header("Location: Index.php?success=1");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>