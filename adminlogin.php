<?php
session_start();
include 'db.php'; // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate email and password
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password.'); window.location.href='adminlogin.html';</script>";
        exit();
    }

    // Fetch admin details based on Email
    $stmt = $conn->prepare("SELECT Id, Name, Email, Password FROM admin WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        
        // ✅ Compare plaintext passwords directly (not recommended)
        if ($password === $admin['Password']) {  
            $_SESSION['admin_id'] = $admin['Id'];  
            $_SESSION['admin_name'] = $admin['Name'];  
            $_SESSION['admin_email'] = $admin['Email'];

            echo "<script>alert('Login successful!'); window.location.href='admindashboard.php';</script>";
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='adminlogin.html';</script>";
        }
    } else {
        echo "<script>alert('Admin not found!'); window.location.href='adminlogin.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
