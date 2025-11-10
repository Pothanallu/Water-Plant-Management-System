<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pothan";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = htmlspecialchars($_POST['name']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $phoneno = htmlspecialchars($_POST['phoneno']);
    $email = htmlspecialchars($_POST['email']);
    $mark = htmlspecialchars($_POST['mark']);
    $address = htmlspecialchars($_POST['address']);
    $password = $_POST['password']; // Store password as plain text

    // Check if email already exists
    $check_email_sql = "SELECT Email FROM user WHERE Email = ?";
    $check_stmt = $conn->prepare($check_email_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Email already exists. Please use a different email.'); window.location.href='signup.html';</script>";
    } else {
        // Insert new user
        $sql = "INSERT INTO user (Name, LastName, PhoneNo, Email, Landmark, Address, Password) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $firstname, $lastname, $phoneno, $email, $mark, $address, $password);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $firstname;
            echo "<script>alert('Registration Successful!'); window.location.href='login.html';</script>";
        } else {
            echo "<script>alert('Registration Failed. Try again.'); window.location.href='signup.html';</script>";
        }
        $stmt->close();
    }
    
    $check_stmt->close();
    $conn->close();
}
?>
