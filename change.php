<?php
session_start();
include 'db.php'; // Include the database connection file

// Initialize variables
$email = '';
$name = '';
$lastname = '';

// Check if user is logged in (session exists)
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Fetch user's name and last name from the database
    $stmt = $conn->prepare("SELECT Name, Password FROM user WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['Name'];
        $password = $row['Password']; // Fetch last name
    }
    // Closing statement and connection
    $stmt->close();
} else {
    // Redirect to login page if no session
    header("Location: forc.html");
    exit();
}

// If form is submitted, validate the last name and update the password
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputPassword = $_POST['password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check if last name matches and passwords are the same
    if ($inputPassword === $password && $newPassword === $confirmPassword) {
    // Update the password in the database
    $updateStmt = $conn->prepare("UPDATE user SET Password = ? WHERE Email = ?");
    $updateStmt->bind_param("ss", $newPassword, $email);
    $updateStmt->execute();

    if ($updateStmt->affected_rows > 0) {
        session_unset();  // Remove all session variables
        session_destroy();  // Destroy the session

        // Success alert and redirect
        echo "<script>
                alert('Password updated successfully!');
                window.location.href='login.html';
              </script>";
        exit();
    } else {
        // Failure alert
        echo "<script>
                alert('Password update failed. Please try again.');
                window.location.href='change.php';
              </script>";
        exit();
    }

    $updateStmt->close();
} else {
    // Mismatch alert
    echo "<script>
            alert('Old Password not match or passwords do not match.');
            window.location.href='change.php';
          </script>";
    exit();
}

}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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

        // If the passwords don't match, prevent form submission and show an error message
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
    <form action="change.php" method="post" onsubmit="validateResetForm(event)">
      <div class="form-container">
        <button
          class="cancel-btn"
          onclick="window.location.href='forc.html'; return false;"
        >
          ✖
        </button>
        <h1>Change Password</h1>

        <!-- Display user name and email -->
        <div class="user-info">
          <p>
            <strong>Name:</strong>
            <?php echo $name ? $name : 'Not Available'; ?>
          </p>
          <p>
            <strong>Email:</strong>
            <?php echo $email ? $email : 'Not Available'; ?>
          </p>
        </div>

        <p>Enter your old password and a new one.</p>

        <div class="form-group">
          <label for="password">Old Password:</label>
          <input type="text" id="password" name="password" required />
        </div>

        <div class="form-group">
          <label for="new-password">New Password:</label>
          <input
            type="password"
            id="new-password"
            name="new_password"
            required
          />
        </div>

        <div class="form-group">
          <label for="confirm-password">Confirm Password:</label>
          <input
            type="password"
            id="confirm-password"
            name="confirm_password"
            required
          />
          <div id="password-error" class="error"></div>
        </div>

        <button type="submit">Update Password</button>
      </div>
    </form>
  </body>
</html>
