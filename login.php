<?php
// Start session
session_start();

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pothan";

// Establish database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password']; // User input password (plain text)

    // Prepare SQL statement to fetch user data
    $sql = "SELECT ID, Name, Email, Password FROM user WHERE Email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check if the entered password matches the stored password
        if ($password === $user['Password']) {  // If using plain text passwords
            // Store user data in session
            $_SESSION['user_id'] = $user['ID'];
            $_SESSION['user_name'] = $user['Name'];
            $_SESSION['user_email'] = $user['Email'];
            $_SESSION['user_logged_in'] = true;

            // Alert and redirect
            echo "<script>
                    alert('Successfully Logged In');
                    window.location.href = 'home.php';
                  </script>";
            exit();
        } else {
            // Incorrect password
            echo "<script>
                    alert('Invalid email or password. Try again.');
                    window.location.href = 'login.html';
                  </script>";
            exit();
        }
    } else {
        // User not found
        echo "<script>
                alert('Invalid email or password. Try again.');
                window.location.href = 'login.html';
              </script>";
        exit();
    }

    // Close resources
    $stmt->close();
}

// Close connection
$conn->close();
?>
