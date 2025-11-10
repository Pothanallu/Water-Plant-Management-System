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
    if (!empty($_POST['email']) && !empty($_POST['action'])) {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $action = $_POST['action'];

        // Check if email exists in the database
        $sql = "SELECT ID, Name FROM user WHERE Email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['email'] = $email;  // Store email in session
            $_SESSION['user_id'] = $user['ID']; // Store user ID
            $_SESSION['user_name'] = $user['Name']; // Store user name if needed

            // Debugging: Ensure correct redirection
            if ($action === "forgot") {
                header("Location: reset.php");
                exit();
            } elseif ($action === "change") {
                header("Location: change.php");
                exit();
            } else {
                echo "<script>
                        alert('Invalid action selected.');
                        window.location.href = 'forc.html';
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('Email not found. Please enter a registered email.');
                    window.location.href = 'forc.html';
                  </script>";
            exit();
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('Invalid request. Please try again.');
                window.location.href = 'forc.html';
              </script>";
        exit();
    }
}

$conn->close();
?>
