<?php
session_start();
include 'db.php'; // Database connection

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch admin details using the correct column name `Id`
$adminId = $_SESSION['admin_id'];
$query = "SELECT * FROM admin WHERE Id = ?"; // Fixed column name
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $adminId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $newName = $_POST['name'];
    $newEmail = $_POST['email'];
    $newPassword = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $admin['Password'];

    $updateQuery = "UPDATE admin SET Name = ?, Email = ?, Password = ? WHERE Id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "sssi", $newName, $newEmail, $newPassword, $adminId);
    $updateResult = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($updateResult) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='settings.php';</script>";
    } else {
        echo "<script>alert('Error updating profile. Try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .form-container {
            width: 50%;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
        button {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="adminorders.php">Orders</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="settings.php" class="active">Settings</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Admin Settings</h1>

        <div class="form-container">
            <form method="POST">
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo $admin['Name']; ?>" required>

                <label>Email:</label>
                <input type="email" name="email" value="<?php echo $admin['Email']; ?>" required>

                <label>New Password (leave blank to keep current password):</label>
                <input type="password" name="password">

                <button type="submit" name="update_profile">Update Profile</button>
            </form>
        </div>
    </div>

</body>
</html>
