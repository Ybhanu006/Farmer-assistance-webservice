<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize input to prevent SQL Injection
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 2. Query the users table
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // 3. Store user details in Session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_email'] = $user['email']; // Critical for the Profile page

        // 4. Redirect to index.html or profile.php
        header("Location: index.html?user=" . urlencode($user['fullname'])); 
        exit();
    } else {
        // 5. Error handling
        echo "<script>alert('Invalid Email or Password'); window.location='login.html';</script>";
    }
}
?>