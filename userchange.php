<?php
session_start();
include 'db.php'; // Include the database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$email = '';
$name = '';
$password = '';

// Fetch user details from the database
$stmt = $conn->prepare("SELECT Email, Name, Password FROM user WHERE ID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $email = $row['Email'];
    $name = $row['Name'];
    $password = $row['Password']; // Stored plain-text password
}
$stmt->close();

// If form is submitted, validate and update password
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputPassword = $_POST['password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Compare passwords directly (since they are stored in plain text)
    if ($inputPassword === $password) {
        if ($newPassword === $confirmPassword) {
            // Update the password in the database (stored in plain text)
            $updateStmt = $conn->prepare("UPDATE user SET Password = ? WHERE Email = ?");
            $updateStmt->bind_param("si", $newPassword, $email);
            $updateStmt->execute();

            if ($updateStmt->affected_rows > 0) {
                session_unset();
                session_destroy();
                echo "<script>alert('Password updated successfully!'); window.location.href='login.html';</script>";
                exit();
            } else {
                echo "<script>alert('Password update failed. Please try again.'); window.location.href='userchange.php';</script>";
                exit();
            }
            $updateStmt->close();
        } else {
            echo "<script>alert('New passwords do not match.'); window.location.href='userchange.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Old password is incorrect.'); window.location.href='userchange.php';</script>";
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="rorc.css" />
    <style>
      .form-container {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        text-align: center;
      }
      .form-group {
        margin-bottom: 15px;
        text-align: left;
      }
      .error {
        color: red;
        font-size: 0.9rem;
      }
      .user-info {
          background: #f8f9fa;
          padding: 15px;
          border-radius: 8px;
          box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
          margin-bottom: 20px;
          text-align: left;
      }
      .user-info p {
          font-size: 1rem;
          color: #333;
          margin: 5px 0;
      }
      .user-info strong {
          color: #007bff;
          font-weight: 600;
      }
    </style>
    <script>
      function validateResetForm(event) {
        const newPassword = document.getElementById("new-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;
        const passwordError = document.getElementById("password-error");

        if (newPassword !== confirmPassword) {
          passwordError.textContent = "Passwords do not match.";
          event.preventDefault();
        } else {
          passwordError.textContent = "";  // Clear the error message
        }
      }
    </script>
</head>
<body>
    <form action="userchange.php" method="post" onsubmit="validateResetForm(event)">
        <div class="form-container">
            <button class="cancel-btn" onclick="window.location.href='home.php'; return false;">✖</button>
            <h1>Change Password</h1>
            <div class="user-info">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($name) ?: 'Not Available'; ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email) ?: 'Not Available'; ?></p>
            </div>
            <div class="form-group">
                <label for="password">Old Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="new-password">New Password:</label>
                <input type="password" id="new-password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm_password" required>
                <div id="password-error" class="error"></div>
            </div>
            <button type="submit">Update Password</button>
            <p class="link">
          <a href="userreset.php">Forgot Password?</a>
        </p>
        </div>
    </form>
</body>
</html>
