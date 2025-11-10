<?php
session_start();
include 'db.php'; // Include database connection

// Handle user update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $userId = $_POST['user_id'];
    $newName = $_POST['name'];
    $newPhone = $_POST['phone'];
    $newEmail = $_POST['email'];
    $newLandmark = $_POST['landmark'];
    $newAddress = $_POST['address'];

    // Update user details
    $updateQuery = "UPDATE user SET Name = ?, PhoneNo = ?, Email = ?, Landmark = ?, Address = ? WHERE Id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "sssssi", $newName, $newPhone, $newEmail, $newLandmark, $newAddress, $userId);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($result) {
        echo "<script>alert('User updated successfully!'); window.location.href='users.php';</script>";
    } else {
        echo "<script>alert('Failed to update user. Try again!');</script>";
    }
}

// Fetch users
$usersQuery = "SELECT * FROM user ORDER BY Id DESC";
$usersResult = mysqli_query($conn, $usersQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .edit-form {
            display: none;
        }
        .edit-btn, .cancel-btn, .save-btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #008CBA;
            color: white;
        }
        .cancel-btn {
            background-color: #f44336;
            color: white;
        }
        .save-btn {
            background-color: #4CAF50;
            color: white;
        }
    </style>
    <script>
        function toggleEdit(userId) {
            let row = document.getElementById("edit-form-" + userId);
            let button = document.getElementById("edit-btn-" + userId);
            if (row.style.display === "none") {
                row.style.display = "table-row";
                button.textContent = "Cancel";
                button.classList.remove("edit-btn");
                button.classList.add("cancel-btn");
            } else {
                row.style.display = "none";
                button.textContent = "Edit";
                button.classList.remove("cancel-btn");
                button.classList.add("edit-btn");
            }
        }
    </script>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="adminorders.php">Orders</a></li>
            <li><a href="users.php" class="active">Users</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Manage Users</h1>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Landmark</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($usersResult)) { ?>
                <tr>
                    <td><?php echo $row['Id']; ?></td>
                    <td><?php echo $row['Name']; ?></td>
                    <td><?php echo $row['PhoneNo']; ?></td>
                    <td><?php echo $row['Email']; ?></td>
                    <td><?php echo $row['Landmark']; ?></td>
                    <td><?php echo $row['Address']; ?></td>
                    <td>
                        <button class="edit-btn" id="edit-btn-<?php echo $row['Id']; ?>" onclick="toggleEdit(<?php echo $row['Id']; ?>)">Edit</button>
                    </td>
                </tr>
                <!-- Editable Row (Initially Hidden) -->
                <tr id="edit-form-<?php echo $row['Id']; ?>" class="edit-form">
                    <form method="POST" action="users.php">
                        <td><?php echo $row['Id']; ?></td>
                        <td><input type="text" name="name" value="<?php echo $row['Name']; ?>"></td>
                        <td><input type="text" name="phone" value="<?php echo $row['PhoneNo']; ?>"></td>
                        <td><input type="email" name="email" value="<?php echo $row['Email']; ?>"></td>
                        <td><input type="text" name="landmark" value="<?php echo $row['Landmark']; ?>"></td>
                        <td><input type="text" name="address" value="<?php echo $row['Address']; ?>"></td>
                        <td>
                            <input type="hidden" name="user_id" value="<?php echo $row['Id']; ?>">
                            <button type="submit" name="update_user" class="save-btn">Save</button>
                        </td>
                    </form>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
