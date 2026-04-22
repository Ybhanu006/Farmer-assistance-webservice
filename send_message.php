<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO messages (farmer_name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$msg')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Your message has been sent successfully!'); window.location='index.html';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>